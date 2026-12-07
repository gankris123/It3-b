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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Accomplishment Report</title>

    <link
        href="https://fonts.googleapis.com/icon?family=Material+Icons"
        rel="stylesheet"
    >

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            font-family: Roboto, system-ui, -apple-system, sans-serif;
            color: #212121;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .dashboard {
            max-width: 1300px;
            width: 100%;
        }

        .topbar {
            width: 100%;
            max-width: 1300px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1976d2;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .profile-name {
            font-weight: 500;
            color: #212121;
            font-size: 0.95rem;
        }

        .profile-status {
            font-size: 0.75rem;
            color: #9e9e9e;
        }

        .topbar a {
            color: #1976d2;
            text-decoration: none;
            font-weight: 500;
        }

        .stat-card,
        .chart-card,
        .recent-list {
            background: #fff;
            border-radius: 2px;
            box-shadow:
                0 2px 2px 0 rgba(0, 0, 0, 0.14),
                0 3px 1px -2px rgba(0, 0, 0, 0.12),
                0 1px 5px 0 rgba(0, 0, 0, 0.2);
            transition: box-shadow 0.3s;
        }

        .stat-card:hover,
        .chart-card:hover,
        .recent-list:hover {
            box-shadow:
                0 4px 5px 0 rgba(0, 0, 0, 0.14),
                0 1px 10px 0 rgba(0, 0, 0, 0.12),
                0 2px 4px -1px rgba(0, 0, 0, 0.3);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            border-top: 3px solid #1976d2;
        }

        .stat-card:nth-child(2) {
            border-top-color: #4caf50;
        }

        .stat-card:nth-child(3) {
            border-top-color: #ff9800;
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 500;
            color: #757575;
        }

        .stat-header .material-icons {
            font-size: 1.8rem;
            color: #bdbdbd;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 400;
            color: #212121;
            line-height: 1.2;
        }

        .stat-sub {
            font-size: 0.85rem;
            color: #9e9e9e;
            margin-top: 0.3rem;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            padding: 1.5rem;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 500;
            color: #212121;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 0.8rem;
        }

        canvas {
            display: block;
            width: 100% !important;
            height: auto !important;
            max-height: 200px;
        }

        .recent-list {
            padding: 1.5rem;
        }

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 0.8rem;
        }

        .recent-header h3 {
            font-weight: 500;
            font-size: 1.1rem;
            color: #212121;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .recent-header h3 .material-icons {
            color: #1976d2;
        }

        .row-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #eeeeee;
            font-size: 0.95rem;
        }

        .row-item:last-child {
            border-bottom: none;
        }

        .row-desc {
            font-weight: 500;
            color: #424242;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
        }

        .row-date {
            color: #616161;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .chip {
            font-size: 0.75rem;
            padding: 0.3rem 0.8rem;
            border-radius: 16px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .chip.linked {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .chip.general {
            background: #fff3e0;
            color: #ef6c00;
        }

        .row-desc .material-icons,
        .row-date .material-icons {
            font-size: 1.1rem;
            color: #9e9e9e;
        }

        @media (max-width: 760px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .row-item {
                flex-wrap: wrap;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body>