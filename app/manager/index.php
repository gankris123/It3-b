<?php
// Database Connection
$host = 'localhost';
$db = 'it3b_lab_db';
$user ='root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host; dbname=$db; charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false
];

try{
    $pdo = new PDO($dsn,$user,$pass,$options);
}catch(PDOException $e){
    die("Database connection failed" . $e->getMessage());
}

// Session
session_start();

// Determine current section
$section = $_GET['section'] ?? 'agents';

// CRUD Operations
$action = $_GET['action'] ?? '';


// Agents

// Fetch agents
if ($section === 'agents') {
    $stmt = $pdo->query("
        SELECT *
        FROM agents
        ORDER BY agent_id DESC
    ");

    $agents = $stmt->fetchAll();
}

// Create Agent
if ($section === 'agents' && $action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $firstName     = trim($_POST['agent_first_name'] ?? '');
        $lastName      = trim($_POST['agent_last_name'] ?? '');
        $position      = trim($_POST['agent_position'] ?? '');
        $contactNumber = trim($_POST['agent_contact_number'] ?? '');
        $email         = trim($_POST['agent_email'] ?? '');
        $address       = trim($_POST['agent_address'] ?? '');

        if ($firstName !== '' && $lastName !== '' && $position !== '' && $contactNumber !== '' && $email !== '' && $address !== '') {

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

            $stmt->execute([
                'AGT-' . strtoupper(substr(uniqid(), -6)),
                $firstName,
                $lastName,
                $position,
                $contactNumber,
                $email,
                $address
            ]);

            header("Location: index.php?section=agents");
            exit;
        }
    }
}

// Update Agent
if ($section === 'agents' && $action === 'update') {

    $agentId = (int) ($_GET['id'] ?? 0);

    // Retrieve Agent Information
    $stmt = $pdo->prepare("
        SELECT *
        FROM agents
        WHERE agent_id = ?
    ");

    $stmt->execute([$agentId]);
    $agent = $stmt->fetch();

    // Update Agent Info
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $firstName     = trim($_POST['agent_first_name'] ?? '');
        $lastName      = trim($_POST['agent_last_name'] ?? '');
        $position      = trim($_POST['agent_position'] ?? '');
        $contactNumber = trim($_POST['agent_contact_number'] ?? '');
        $email         = trim($_POST['agent_email'] ?? '');
        $address       = trim($_POST['agent_address'] ?? '');
        $status        = trim($_POST['agent_status'] ?? '');

        if ($firstName !== '' && $lastName !== '' && $position !== '' && $contactNumber !== '' && $email !== '' && $address !== '' && $status !== '') {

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

            $stmt->execute([
                $firstName,
                $lastName,
                $position,
                $contactNumber,
                $email,
                $address,
                $status,
                $agentId
            ]);

            header("Location: index.php?section=agents");
            exit;
        }
    }
}

// Baranggay
if ($section === 'baranggay') {
    $stmt = $pdo->query("
        SELECT *
        FROM baranggay
        ORDER BY baranggay_id DESC
    ");

    $baranggays = $stmt->fetchAll();
}

// Create Baranggay
if ($section === 'baranggay' && $action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['baranggay_name'] ?? '');
    $location = trim($_POST['baranggay_location'] ?? '');
    $area     = trim($_POST['area_description'] ?? '');
    $captain  = trim($_POST['baranggay_captain'] ?? '');
    $contact  = trim($_POST['baranggay_contact_number'] ?? '');

    if ($name !== '' && $location !== '' && $area !== '') {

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

        $stmt->execute([
            $name,
            $location,
            $area,
            $captain,
            $contact
        ]);

        header("Location: index.php?section=baranggay");
        exit;
    }
}

// Update Baranggay
if ($section === 'baranggay' && $action === 'update') {

    $id = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM baranggay
        WHERE baranggay_id = ?
    ");

    $stmt->execute([$id]);
    $baranggay = $stmt->fetch();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name     = trim($_POST['baranggay_name'] ?? '');
        $location = trim($_POST['baranggay_location'] ?? '');
        $area     = trim($_POST['area_description'] ?? '');
        $captain  = trim($_POST['baranggay_captain'] ?? '');
        $contact  = trim($_POST['baranggay_contact_number'] ?? '');

        if ($name !== '' && $location !== '' && $area !== '') {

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

            $stmt->execute([
                $name,
                $location,
                $area,
                $captain,
                $contact,
                $id
            ]);

            header("Location: index.php?section=baranggay");
            exit;
        }
    }
}

// Delete Baranggay
if ($section === 'baranggay' && $action === 'delete') {
    $id = (int) ($_GET['id'] ?? 0);

    $pdo->prepare("
        DELETE FROM baranggay
        WHERE baranggay_id = ?
    ")->execute([$id]);

    header("Location: index.php?section=baranggay");
    exit;
}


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

// Create Assignment
if ($section === 'assignments' && $action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $agentId    = (int) ($_POST['agent_id'] ?? 0);
    $barangayId = (int) ($_POST['barangay_id'] ?? 0);
    $shift      = trim($_POST['shift_name'] ?? 'whole_day');
    $assignmentDate    = trim($_POST['assignment_date'] ?? '');
    $assignmentEndDate = trim($_POST['assignment_end_date'] ?? '');

    if ($assignmentDate === '') {
        $assignmentDate = date('Y-m-d H:i:s');
    }

    if ($agentId > 0 && $barangayId > 0) {

        // Re-check agent status on the server
        $stmt = $pdo->prepare("
            SELECT agent_status
            FROM agents
            WHERE agent_id = ?
        ");
        $stmt->execute([$agentId]);
        $agentRow = $stmt->fetch();

        if (!$agentRow || $agentRow['agent_status'] !== 'available') {
            $_SESSION['alert'] = 'This agent is still on mission and cannot be assigned again.';
            header("Location: index.php?section=assignments&action=create");
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO assignments (
                agent_id,
                baranggay_id,
                shift_name,
                assignment_date,
                assignment_end_date
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $agentId,
            $barangayId,
            $shift,
            $assignmentDate,
            $assignmentEndDate !== '' ? $assignmentEndDate : null
        ]);

        $pdo->prepare("
            UPDATE agents
            SET agent_status = 'assigned'
            WHERE agent_id = ?
        ")->execute([$agentId]);

        header("Location: index.php?section=assignments");
        exit;
    }
}

// Update Assignment
if ($section === 'assignments' && $action === 'update') {

    $id = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM assignments
        WHERE assignment_id = ?
    ");
    $stmt->execute([$id]);
    $assignment = $stmt->fetch();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $agentId           = (int) ($_POST['agent_id'] ?? 0);
        $barangayId        = (int) ($_POST['barangay_id'] ?? 0);
        $shift             = trim($_POST['shift_name'] ?? 'whole_day');
        $assignmentDate    = trim($_POST['assignment_date'] ?? '');
        $assignmentEndDate = trim($_POST['assignment_end_date'] ?? '');

        if ($agentId > 0 && $barangayId > 0) {

            $stmt = $pdo->prepare("
                UPDATE assignments
                SET
                    agent_id = ?,
                    baranggay_id = ?,
                    shift_name = ?,
                    assignment_date = ?,
                    assignment_end_date = ?
                WHERE assignment_id = ?
            ");

            $stmt->execute([
                $agentId,
                $barangayId,
                $shift,
                $assignmentDate,
                $assignmentEndDate !== '' ? $assignmentEndDate : null,
                $id
            ]);

            header("Location: index.php?section=assignments");
            exit;
        }
    }
}

// Done Assignment
if ($section === 'assignments' && $action === 'done') {

    $id = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT agent_id
        FROM assignments
        WHERE assignment_id = ?
    ");

    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if ($row) {
        $pdo->prepare("
            UPDATE assignments
            SET
                assignment_status = 'completed',
                assignment_end_date = CURRENT_TIMESTAMP
            WHERE assignment_id = ?
        ")->execute([$id]);

        $pdo->prepare("
            UPDATE agents
            SET agent_status = 'available'
            WHERE agent_id = ?
        ")->execute([$row['agent_id']]);

        // Reflect to agent's accomplishments
        $pdo->prepare("
            INSERT INTO accomplishments (agent_id, assignment_id, accomplishment_description)
            VALUES (?, ?, ?)
        ")->execute([
            $row['agent_id'],
            $id,
            'Completed assignment #' . $id
        ]);
    }

    header("Location: index.php?section=assignments");
    exit;
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
</head>
<body>
    <h1>Simple Library System</h1>
    <a href="../auth/signout.php">Sign Out</a>
    <nav>
        <a href="index.php?section=students">Students</a>
        <a href="index.php?section=books">Books</a>
        <a href="index.php?section=borrow">Borrow</a>
    </nav>
    <hr>
    <?php if($section==='students'): ?>
        <h1>Students</h1>
        <p>
            <a href="index.php?section=students&action=create">
                Add Student
            </a>
        </p>

        <?php if($action==='create'): ?>

            <h2>Add student</h2>

            <form method="POST">
                <p>
                    <label>First Name</label>
                    <br>
                    <input type="text"
                        name="student_first_name"
                        required
                    />
                </p>
                <p>
                    <label>Last Name</label>
                    <br>
                    <input type="text"
                        name="student_last_name"
                        required
                    />
                </p>
                
                <p>
                    <label>Course</label>
                    <br>
                    <input type="text"
                        name="student_course"
                        required
                    />
                </p>

                <button type="submit">
                    Save
                </button>

                <a href="index.php?section=students">
                    Cancel
                </a>
            </form>

        <?php elseif($action==='update'): ?>

            <h2>Update Student</h2>

            <form method="POST">
                <p>
                    <label>First Name</label>
                    <br>
                    <input type="text"
                        name="student_first_name"
                        value="<?=  htmlspecialchars($student['student_first_name'])?>"
                        required
                    />
                </p>
                <p>
                    <label>Last Name</label>
                    <br>
                    <input type="text"
                        name="student_last_name"
                        value="<?=  htmlspecialchars($student['student_last_name'])?>"
                        required
                    />
                </p>
                
                <p>
                    <label>Course</label>
                    <br>
                    <input type="text"
                        name="student_course"
                        value="<?=  htmlspecialchars($student['student_course'])?>"
                        required
                    />
                </p>

                <button type="submit">
                    Update
                </button>

                <a href="index.php?section=students">
                    Cancel
                </a>
            </form>

        <?php else: ?>

        <table border="1" cellpadding="8">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Course</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($student['student_id']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['student_first_name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['student_last_name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['student_course']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['student_created_at']) ?>
                            </td>
                            <td>
                                <a href="index.php?section=students&action=update&id=<?= $student['student_id'] ?>">Edit</a>
                                |
                                <a>Delete</a>
                            </td>

                        </tr>
                    <?php endforeach?>
                </tbody>
            </table>

        <?php endif; ?>

    
    <?php endif; ?>

    <?php if($section==='books'): ?>

            <h2>Books</h2>

            <p>
                <a href="index.php?section=books&action=create">
                    Add Book
                </a>
            </p>

            <?php if ($action === 'create'): ?>

                <h3>Add Book</h3>

                <form method="POST">

                    <p>
                        <label>Title:</label><br>
                        <input
                            type="text"
                            name="book_title"
                            required
                        >
                    </p>

                    <p>
                        <label>Author:</label><br>
                        <input
                            type="text"
                            name="book_author"
                            required
                        >
                    </p>

                    <p>
                        <label>Category:</label><br>
                        <input
                            type="text"
                            name="book_category"
                            required
                        >
                    </p>

                    <button type="submit">
                        Save
                    </button>

                    <a href="index.php?section=books">
                        Cancel
                    </a>

                </form>

            <?php elseif ($action === 'update'): ?>

                <h3>Update Book</h3>

                <form method="POST">

                    <p>
                        <label>Title:</label><br>
                        <input
                            type="text"
                            name="book_title"
                            value="<?= htmlspecialchars($book['book_title']) ?>"
                            required
                        >
                    </p>

                    <p>
                        <label>Author:</label><br>
                        <input
                            type="text"
                            name="book_author"
                            value="<?= htmlspecialchars($book['book_author']) ?>"
                            required
                        >
                    </p>

                    <p>
                        <label>Category:</label><br>
                        <input
                            type="text"
                            name="book_category"
                            value="<?= htmlspecialchars($book['book_category']) ?>"
                            required
                        >
                    </p>

                    <button type="submit">
                        Update
                    </button>

                    <a href="index.php?section=books">
                        Cancel
                    </a>

                </form>

            <?php else: ?>

                <table border="1" cellpadding="8">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($books as $book): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($book['book_id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($book['book_title']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($book['book_author']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($book['book_category']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($book['book_created_at']) ?>
                                </td>

                                <td>

                                    <a href="index.php?section=books&action=update&id=<?= $book['book_id'] ?>">
                                        Edit
                                    </a>

                                    |

                                    <a
                                        href="index.php?section=books&action=delete&id=<?= $book['book_id'] ?>"
                                        onclick="return confirm('Delete this book?');"
                                    >
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>


    <?php endif; ?>

    <?php if($section==='borrow'): ?>
        <h1>Borrow</h1>
        <p>
            <a href="index.php?section=borrow&action=create">
                Borrow a Book  
            </a>
        </p>

        <?php if($action==='create'):?>
            <h3>Borrow a Book</h3>

            <form method="POST">

                <label>Student</label>
                <br>
                <select name=student_id required>
                    <option value="">
                        -- Select Student--
                    </option>
                    <?php foreach($students as $student): ?>
                        <option value="<?= $student['student_id']?> ">
                            <?= htmlspecialchars(
                                $student['student_first_name']
                                .' '.
                                $student['student_last_name']
                            )?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <br>
                <br>

                <label>Book</label>
                <br>
                <select name=book_id required>
                    <option value="">
                        -- Select Book--
                    </option>
                    <?php foreach($books as $book): ?>
                        <option value="<?= $book['book_id']?> ">
                            <?= htmlspecialchars(
                                $book['book_title']
                                .'-'.
                                $book['book_author']
                            )?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <br>
                <button type="submit">
                    Borrow
                </button

                <a href="index.php?section=borrow">
                    Cancel
                </a
            </form>



        <?php else: ?>

        <table border="1" cellpadding="8">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach ($borrowRecords as $borrow): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($borrow['borrow_id']) ?>
                        </td>

                        <td>

                            <?= htmlspecialchars(
                                $borrow['student_first_name']
                                . ' '
                                . $borrow['student_last_name']
                            ) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars(
                                $borrow['book_title']
                            ) ?>

                            -
                            <?= htmlspecialchars(
                                $borrow['book_author']
                            ) ?>

                        </td>

                        <td>
                            <?= htmlspecialchars($borrow['borrow_date']) ?>
                        </td>

                        <td>

                            <?php if ($borrow['borrow_return_date']): ?>

                                <?= htmlspecialchars(
                                    $borrow['borrow_return_date']
                                ) ?>

                            <?php else: ?>

                                Not returned

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($borrow['borrow_return_date']): ?>

                                Returned

                            <?php else: ?>

                                Borrowed

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if (!$borrow['borrow_return_date']): ?>

                                <a
                                    href="index.php?section=borrow&action=return&id=<?= $borrow['borrow_id'] ?>"
                                    onclick="return confirm('Mark this book as returned?');"
                                >
                                    Return
                                </a>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>
        <?php endif;?>



    <?php endif; ?>
    
</body>

<?php if (isset($_SESSION['alert'])): ?>

    <script>
        alert(<?=json_encode($_SESSION['alert'])?>);
    </script>

    <?php unset($_SESSION['alert']); ?>

<?php endif; ?>
</html>