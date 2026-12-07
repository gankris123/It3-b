
// Fetch agents
if ($section === 'agents') {
    $stmt = $pdo->query("
        SELECT *
        FROM agents
        ORDER BY agent_id DESC
    ");

    $agents = $stmt->fetchAll();
}


  $stmt = $pdo->prepare("
                INSERT INTO agents (
                    agent_code,
                    agent_first_name,
                    agent_last_name,
                    agent_position,
                    agent_contact_number,
                    agent_email,
                    agent_address
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

 // Retrieve Agent Information
    $stmt = $pdo->prepare("
        SELECT *
        FROM agents
        WHERE agent_id = ?
    ");


    $stmt = $pdo->prepare("
                UPDATE agents
                SET
                    agent_first_name = ?,
                    agent_last_name = ?,
                    agent_position = ?,
                    agent_contact_number = ?,
                    agent_email = ?,
                    agent_address = ?,
                    agent_status = ?
                WHERE agent_id = ?
            ");

// Baranggay
if ($section === 'baranggay') {
    $stmt = $pdo->query("
        SELECT *
        FROM baranggay
        ORDER BY baranggay_id DESC
    ");

    $baranggays = $stmt->fetchAll();
}

        $stmt = $pdo->prepare("
            INSERT INTO baranggay (
                baranggay_name,
                baranggay_location,
                area_description,
                baranggay_captain,
                baranggay_contact_number
            )
            VALUES (?, ?, ?, ?, ?)
        ");


        // Update Baranggay
          $stmt = $pdo->prepare("
        SELECT *
        FROM baranggay
        WHERE baranggay_id = ?
    ");
      $stmt->execute([$id]);
    $baranggay = $stmt->fetch();

        // Prevent duplicate baranggay name
            $check = $pdo->prepare("
                SELECT baranggay_id
                FROM baranggay
                WHERE baranggay_name = ?
                AND baranggay_id <> ?
            ");
            $check->execute([$name, $id]);


            $stmt = $pdo->prepare("
                UPDATE baranggay
                SET
                    baranggay_name = ?,
                    baranggay_location = ?,
                    area_description = ?,
                    baranggay_captain = ?,
                    baranggay_contact_number = ?
                WHERE baranggay_id = ?
            ");

// Assignments
if ($section === 'assignments') {
    $stmt = $pdo->query("
        SELECT
            a.*,
            ag.agent_first_name,
            ag.agent_last_name, 
            b.baranggay_name
        FROM assignments a
        INNER JOIN agents ag
            ON a.agent_id = ag.agent_id
        INNER JOIN baranggay b
            ON a.baranggay_id = b.baranggay_id
        ORDER BY a.assignment_id DESC
    ");

    $assignments = $stmt->fetchAll();

    // Fetch agents for assignment form
    $stmt = $pdo->query("
        SELECT
            agent_id,
            agent_first_name,
            agent_last_name,
            agent_status
        FROM agents
        ORDER BY agent_last_name
    ");

    $availableAgents = $stmt->fetchAll();

    // Fetch barangays for assignment form
    $stmt = $pdo->query("
        SELECT
            baranggay_id,
            baranggay_name
        FROM baranggay
        ORDER BY baranggay_name
    ");

    $barangayList = $stmt->fetchAll();
}

