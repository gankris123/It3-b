<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

// ---------- 1. RESOLVE AGENT ----------
$stmt = $pdo->prepare("
    SELECT agent_id, agent_first_name, agent_last_name
    FROM agents
    WHERE user_id = :uid
    LIMIT 1
");
$stmt->execute([':uid' => $_SESSION['user_id']]);

$agent = $stmt->fetch();

$agentId   = $agent['agent_id'] ?? null;
$agentName = $agent
    ? trim($agent['agent_first_name'] . ' ' . $agent['agent_last_name'])
    : '';

$initials = $agent
    ? strtoupper(
        substr($agent['agent_first_name'], 0, 1) .
        substr($agent['agent_last_name'], 0, 1)
    )
    : 'AG';

// ---------- 2. KPI COUNTS ----------
$totalAcc   = 0;
$monthAcc   = 0;
$assignedAcc = 0;

$recent = [];

$monthLabels = [];
$monthCounts = [];

$barangayLabels = [];
$barangayCounts = [];

if ($agentId) {

    $totalAcc = (int) $pdo->query("
        SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . (int) $agentId
    )->fetchColumn();

    $monthAcc = (int) $pdo->query("
        SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . (int) $agentId . "
        AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
    ")->fetchColumn();

    $assignedAcc = (int) $pdo->query("
        SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . (int) $agentId . "
        AND assignment_id IS NOT NULL
    ")->fetchColumn();

    // ---------- 3. RECENT ACCOMPLISHMENTS ----------
    $rStmt = $pdo->prepare("
        SELECT accomplishment_description, created_at, assignment_id
        FROM accomplishments
        WHERE agent_id = :aid
        ORDER BY accomplishment_id DESC
        LIMIT 8
    ");

    $rStmt->execute([':aid' => $agentId]);
    $recent = $rStmt->fetchAll();

    // ---------- 4. ACCOMPLISHMENTS LAST 6 MONTHS ----------
    $mStmt = $pdo->prepare("
        SELECT
            DATE_FORMAT(created_at, '%Y-%m') AS m,
            COUNT(*) AS c
        FROM accomplishments
        WHERE agent_id = :aid
        AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY m
        ORDER BY m ASC
    ");

    $mStmt->execute([':aid' => $agentId]);

    $monthly = [];

    foreach ($mStmt->fetchAll() as $r) {
        $monthly[$r['m']] = (int) $r['c'];
    }

    for ($i = 5; $i >= 0; $i--) {
        $d = date('Y-m', strtotime("-$i months"));

        $monthLabels[] = date('M', strtotime($d . '-01'));
        $monthCounts[] = $monthly[$d] ?? 0;
    }

    // ---------- 5. ACCOMPLISHMENTS BY BARANGAY ----------
    $bStmt = $pdo->prepare("
        SELECT
            b.baranggay_name,
            COUNT(a.accomplishment_id) AS c
        FROM accomplishments a
        JOIN assignments s
            ON a.assignment_id = s.assignment_id
        JOIN baranggay b
            ON s.baranggay_id = b.baranggay_id
        WHERE a.agent_id = :aid
        GROUP BY b.baranggay_id, b.baranggay_name
        ORDER BY c DESC
    ");

    $bStmt->execute([':aid' => $agentId]);

    foreach ($bStmt->fetchAll() as $r) {
        $barangayLabels[] = htmlspecialchars($r['baranggay_name']);
        $barangayCounts[] = (int) $r['c'];
    }
}
?>