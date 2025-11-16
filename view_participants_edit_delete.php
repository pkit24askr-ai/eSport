<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-success text-center'>" . htmlspecialchars($_SESSION['message']) . "</div>";
    unset($_SESSION['message']);
}
include 'dbconnect.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // CREATE new participant
    if (isset($_POST['action']) && $_POST['action'] === 'create') {
        $stmt = $conn->prepare("INSERT INTO participant (firstname, surname, email, kills, deaths, team_id) 
                                VALUES (:firstname, :surname, :email, :kills, :deaths, :team_id)");
        $stmt->execute([
            ':firstname' => $_POST['firstname'],
            ':surname' => $_POST['surname'],
            ':email' => $_POST['email'],
            ':kills' => $_POST['kills'] ?? 0,
            ':deaths' => $_POST['deaths'] ?? 0,
            ':team_id' => $_POST['team_id'] ?: null,
        ]);
        $_SESSION['message'] = "Participant created successfully!";
        header("Location: view_participants_edit_delete.php");
        exit;
    }

    // UPDATE participant
    if (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $stmt = $conn->prepare("UPDATE participant 
                                SET firstname=:firstname, surname=:surname, email=:email, kills=:kills, deaths=:deaths, team_id=:team_id 
                                WHERE id=:id");
        $stmt->execute([
            ':firstname' => $_POST['firstname'],
            ':surname' => $_POST['surname'],
            ':email' => $_POST['email'],
            ':kills' => $_POST['kills'],
            ':deaths' => $_POST['deaths'],
            ':team_id' => $_POST['team_id'] ?: null,
            ':id' => $_POST['id']
        ]);
        $_SESSION['message'] = "Participant updated successfully!";
        header("Location: view_participants_edit_delete.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM participant ORDER BY surname, firstname");
    $stmt->execute();
    $participant = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Participant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #111422 0%, #23243d 100%);
            color: #f5f6fa;
            font-family: 'Orbitron', Arial, sans-serif;
            min-height: 100vh;
        }

        .esport-card {
            background: rgba(22, 25, 33, 0.98);
            max-width: 1100px;
            margin: 50px auto;
            border-radius: 22px;
            box-shadow: 0 0 32px 6px #00ffe722;
            padding: 2.4rem 2.2rem 2rem 2.2rem;
        }

        .esport-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 900;
            color: #00ffe7;
            text-shadow: 0 0 15px #00ffe7cc, 0 2px 0 #000;
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }

        .glow-divider {
            height: 3px;
            background: linear-gradient(90deg, #00ffe7 40%, #8f6aff 100%);
            border-radius: 2px;
            box-shadow: 0 0 18px #00ffe766;
            margin-bottom: 2rem;
        }

        .table {
            background: #181c2a;
            color: #c7eaff;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #232e4c !important;
            color: #00ffe7 !important;
            border-bottom: 2px solid #00ffe7;
            font-size: 1.07rem;
        }

        td {
            background: #f2f3f5ff !important;
        }

        .edit-row {
            background: #232e4c !important;
        }

        .esport-btn {
            background: linear-gradient(90deg, #00ffe7 30%, #8f6aff 100%);
            color: #111;
            border: none;
            font-weight: bold;
            font-size: 1.09rem;
            letter-spacing: 1px;
            border-radius: 9px;
            padding: 0.6rem 0.9rem;
            box-shadow: 0 0 8px #00ffe7cc;
            transition: background .18s, color .18s;
        }

        .esport-btn:hover {
            background: linear-gradient(90deg, #8f6aff 20%, #00ffe7 100%);
            color: #fff;
        }

        .badge.rounded-pill {
            font-size: 0.95em;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .back-link {
            color: #8f6aff;
            font-size: 1.1em;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #00ffe7;
        }

        .back-link i {
            font-size: 1.2em;
            vertical-align: middle;
            text-shadow: 0 0 7px #00ffe7cc;
        }

        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .popup-message {
            background: #171616ff;
            padding: 24px 32px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(244, 243, 243, 0.25);
            font-size: 18px;
            color: #e8e0e0ff;
            text-align: center;
            min-width: 300px;
            position: relative;
        }

        .popup-close {
            position: absolute;
            top: 8px;
            right: 12px;
            font-size: 22px;
            color: #888;
            cursor: pointer;
            background: none;
            border: none;
        }
    </style>
</head>

<body>
    <?php
    // Popup message logic
    if (isset($_GET['msg'])) {
        $popupMsg = "";
        if ($_GET['msg'] == "deleted")
            $popupMsg = "Participant deleted successfully.";
        else if ($_GET['msg'] == "noid")
            $popupMsg = "No participant ID provided.";
        else if ($_GET['msg'] == "error")
            $popupMsg = "Error deleting participant. Please try again.";

        if ($popupMsg) {
            echo <<<HTML
<div class="popup-overlay" id="popupOverlay">
    <div class="popup-message">
        <button class="popup-close" onclick="document.getElementById('popupOverlay').style.display='none'">&times;</button>
        $popupMsg
    </div>
</div>
HTML;
        }
    }
    ?>
    <div class="container">
        <a href="admin_menu.php" class="back-link d-block mt-4 ms-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Return to Dashboard
        </a>
        <div class="esport-card">
            <div class="esport-title">All Participants</div>
            <div class="glow-divider"></div>
            <?php if ($participant): ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <th>#</th>
                            <th>Firstname</th>
                            <th>Surname</th>
                            <th>Email</th>
                            <th>Kills</th>
                            <th>Deaths</th>
                            <th>Team ID</th>
                            <th>Actions</th>
                        </tr>
                        <?php $counter = 1; ?>
                        <?php foreach ($participant as $p): ?>
                            <tr>
                                <td><?= $counter ?></td>
                                <td><?= htmlspecialchars($p['firstname']) ?></td>
                                <td><?= htmlspecialchars($p['surname']) ?></td>
                                <td><?= htmlspecialchars($p['email']) ?></td>
                                <td><?= htmlspecialchars($p['kills']) ?></td>
                                <td><?= htmlspecialchars($p['deaths']) ?></td>
                                <td><?= htmlspecialchars($p['team_id']) ?></td>
                                <td>
                                    <a href="#"
                                        onclick="document.getElementById('edit-<?= $p['id'] ?>').style.display='table-row';return false;">
                                        <span class="badge rounded-pill text-bg-info">Edit</span>
                                    </a>
                                    |
                                    <a href="delete.php?id=<?= $p['id'] ?>" class="text-danger"
                                        onclick="return confirm('Are you sure you want to delete this participant?');">
                                        <span class="badge rounded-pill text-bg-danger">Delete</span>
                                    </a>
                                </td>
                            </tr>
                            <tr id="edit-<?= $p['id'] ?>" class="edit-row" style="display:none;">
                                <td colspan="8">
                                    <form method="POST" class="row g-2 align-items-center">
                                        <input type="hidden" name="action" value="edit">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <div class="col-sm-2">
                                            <label class="form-label mb-0">Firstname</label>
                                            <input type="text" name="firstname" class="form-control"
                                                value="<?= htmlspecialchars($p['firstname']) ?>" required>
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label mb-0">Surname</label>
                                            <input type="text" name="surname" class="form-control"
                                                value="<?= htmlspecialchars($p['surname']) ?>" required>
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label mb-0">Email</label>
                                            <input type="text" name="email" class="form-control"
                                                value="<?= htmlspecialchars($p['email']) ?>" required>
                                        </div>
                                        <div class="col-sm-1">
                                            <label class="form-label mb-0">Kills</label>
                                            <input type="number" name="kills" class="form-control"
                                                value="<?= htmlspecialchars($p['kills']) ?>" min="0">
                                        </div>
                                        <div class="col-sm-1">
                                            <label class="form-label mb-0">Deaths</label>
                                            <input type="number" name="deaths" class="form-control"
                                                value="<?= htmlspecialchars($p['deaths']) ?>" min="0">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label mb-0">Team Id</label>
                                            <input type="number" name="team_id" class="form-control"
                                                value="<?= htmlspecialchars($p['team_id']) ?>">
                                        </div>
                                        <div class="col-sm-2 d-flex gap-2">
                                            <button type="submit" class="esport-btn btn btn-sm">Update</button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                onclick="document.getElementById('edit-<?= $p['id'] ?>').style.display='none';">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            <?php $counter++; ?>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php else: ?>
                <p>No participants found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>