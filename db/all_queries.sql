
-- 1. FETCH ALL AGENTS (List View)

SELECT *
FROM agents
ORDER BY agent_id DESC;

-- 2. CREATE AGENT (Insert)
INSERT INTO agents (
    agent_code,
    agent_first_name,
    agent_last_name,
    agent_position,
    agent_contact_number,
    agent_email,
    agent_address
)
VALUES (?, ?, ?, ?, ?, ?, ?);


-- 3. GET SINGLE AGENT BY ID (Edit Form)

SELECT *
FROM agents
WHERE agent_id = ?;


-- 4. UPDATE AGENT
UPDATE agents
SET
    agent_first_name = ?,
    agent_last_name = ?,
    agent_position = ?,
    agent_contact_number = ?,
    agent_email = ?,
    agent_address = ?,
    agent_status = ?
WHERE agent_id = ?;


-- 5. FETCH AGENTS FOR ASSIGNMENT DROPDOWN
SELECT
    agent_id,
    agent_first_name,
    agent_last_name,
    agent_status
FROM agents
ORDER BY agent_last_name;



-- 6. CHECK AGENT STATUS (Server-side Validation)

SELECT agent_status
FROM agents
WHERE agent_id = ?;



-- 7. MARK AGENT AS ASSIGNED (After Creating Assignment)

UPDATE agents
SET agent_status = 'assigned'
WHERE agent_id = ?;


-- 8. MARK AGENT AS AVAILABLE (After Completing Assignment)

UPDATE agents
SET agent_status = 'available'
WHERE agent_id = ?;



-- 9. ASSIGNMENTS LIST WITH AGENT NAMES (Join)

SELECT
    a.*,
    ag.agent_first_name,
    ag.agent_last_name,
    b.baranggay_name
FROM assignments a
INNER JOIN agents ag ON a.agent_id = ag.agent_id
INNER JOIN baranggay b ON a.baranggay_id = b.baranggay_id
ORDER BY a.assignment_id DESC;

------------------------------------------
-- BARANGGAY
------------------------------------------
-- FETCH BARANGGAY
 SELECT *
        FROM baranggay
        ORDER BY baranggay_id DESC


INSERT INTO baranggay (
                baranggay_name,
                baranggay_location,
                area_description,
                baranggay_captain,
                baranggay_contact_number
            )
            VALUES (?, ?, ?, ?, ?)


 SELECT *
        FROM baranggay
        WHERE baranggay_id = ?

-- PREVENT DUPLICATE BARANGGAY NAME
SELECT baranggay_id
                FROM baranggay
                WHERE baranggay_name = ?
                AND baranggay_id <> ?

                UPDATE baranggay
                SET
                    baranggay_name = ?,
                    baranggay_location = ?,
                    area_description = ?,
                    baranggay_captain = ?,
                    baranggay_contact_number = ?
                WHERE baranggay_id = ?

----------------------------------------------------
ASSIGNMENTS
----------------------------------------------------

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


-- Fetch agents for assignment form
SELECT
            agent_id,
            agent_first_name,
            agent_last_name,
            agent_status
        FROM agents
        ORDER BY agent_last_name

-- Fetch barangays for assignment form
SELECT
            baranggay_id,
            baranggay_name
        FROM baranggay
        ORDER BY baranggay_name

-- Re-check agent status on the server
    SELECT agent_status
            FROM agents
            WHERE agent_id = ? 

            INSERT INTO assignments (
                agent_id,
                baranggay_id,
                shift_name,
                assignment_date,
                assignment_end_date
            )
            VALUES (?, ?, ?, ?, ?)

            UPDATE agents
            SET agent_status = 'assigned'
            WHERE agent_id = ?
            
-- UPDATE ASSIGNMENT 
 SELECT *
        FROM assignments
        WHERE assignment_id = ?



        UPDATE assignments
                SET
                    agent_id = ?,
                    baranggay_id = ?,
                    shift_name = ?,
                    assignment_date = ?,
                    assignment_end_date = ?
                WHERE assignment_id = ?

-- DONE ASSIGNMENT 
                SELECT agent_id
        FROM assignments
        WHERE assignment_id = ?

        UPDATE assignments
            SET
                assignment_status = 'completed',
                assignment_end_date = CURRENT_TIMESTAMP
            WHERE assignment_id = ?

            UPDATE agents
            SET agent_status = 'available'
            WHERE agent_id = ?

-- Reflect to agent's accomplishments
INSERT INTO accomplishments (
    agent_id,
    assignment_id,
    accomplishment_description
)
VALUES (?,?,?);


// ---------- 1. RESOLVE AGENT ----------

    SELECT agent_id, agent_first_name, agent_last_name
    FROM agents
    WHERE user_id = :uid
    LIMIT 1

    SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . 

    SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . (int) $agentId . "
        AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')

          SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . (int) $agentId . "
        AND assignment_id IS NOT NULL

SELECT COUNT(*)
        FROM accomplishments
        WHERE agent_id = " . (int) $agentId . "
        AND assignment_id IS NOT NULL

---------- 3. RECENT ACCOMPLISHMENTS ----------

SELECT accomplishment_description, created_at, assignment_id
        FROM accomplishments
        WHERE agent_id = :aid
        ORDER BY accomplishment_id DESC
        LIMIT 8

  // ---------- 4. ACCOMPLISHMENTS THIS MONTH ----------

SELECT
            DATE_FORMAT(created_at, '%Y-%m') AS m,
            COUNT(*) AS c
        FROM accomplishments
        WHERE agent_id = :aid
        AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
        GROUP BY m
        ORDER BY m ASC

  // ---------- 5. ACCOMPLISHMENTS BY BARANGAY ----------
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

        