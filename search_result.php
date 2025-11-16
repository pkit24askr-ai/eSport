<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #161921 0%, #23243d 100%);
            color: #f5f6fa;
            font-family: 'Orbitron', Arial, sans-serif;
            min-height: 100vh;
        }

        .esport-card {
            background: rgba(22, 25, 33, 0.98);
            max-width: 950px;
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
            background: #f7f8faff !important;
        }

        h3,
        h5 {
            color: #8f6aff;
        }

        .alert {
            background: #232e4c;
            color: #ff426a;
            border: none;
            font-weight: bold;
            text-align: center;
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
    </style>
</head>

<body>
    <div class="container">
        <a href="admin_menu.php" class="back-link d-block mt-4 ms-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Return to Menu
        </a>
        <div class="esport-card">
            <div class="esport-title">Search Results</div>
            <div class="glow-divider"></div>
            <?php
            include 'dbconnect.php';
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                    $search = $_POST['firstname_surname'] . '%';
                    $stmt = $conn->prepare("SELECT * FROM participant WHERE firstname LIKE :search OR surname LIKE :search");
                    $stmt->bindParam(':search', $search);
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    echo "<h3 class='mb-3'>Participant Search Results</h3>";
                    if (count($results) > 0) {
                        echo "<div class='table-responsive'><table class='table table-bordered'>";
                        echo "<tr><th>Firstname</th><th>Surname</th><th>Email</th><th>Team Id</th></tr>";
                        foreach ($results as $row) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['surname']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['team_id']) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table></div>";
                    } else {
                        echo "<div class='alert'>No participants found matching your search.</div>";
                    }
                } else {
                    $teamSearch = $_POST['team'] . '%';
                    $stmt = $conn->prepare("SELECT * FROM team WHERE name LIKE :team");
                    $stmt->bindParam(':team', $teamSearch);
                    $stmt->execute();
                    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    echo "<h3 class='mb-3'>Team Search Results</h3>";
                    if (count($teams) > 0) {
                        foreach ($teams as $team) {
                            echo "<h5 class='mt-4'>Team: " . htmlspecialchars($team['name']) . " (ID: " . htmlspecialchars($team['id']) . ", Location: " . htmlspecialchars($team['location']) . ")</h5>";
                            $stmtMembers = $conn->prepare("SELECT * FROM participant WHERE team_id = :team_id");
                            $stmtMembers->bindParam(':team_id', $team['id']);
                            $stmtMembers->execute();
                            $members = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);
                            if (count($members) > 0) {
                                echo "<div class='table-responsive'><table class='table table-bordered'>";
                                echo "<tr><th>Firstname</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team ID</th></tr>";
                                foreach ($members as $member) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($member['firstname']) . "</td>";
                                    echo "<td>" . htmlspecialchars($member['surname']) . "</td>";
                                    echo "<td>" . htmlspecialchars($member['email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($member['kills']) . "</td>";
                                    echo "<td>" . htmlspecialchars($member['deaths']) . "</td>";
                                    echo "<td>" . htmlspecialchars($member['team_id']) . "</td>";
                                    echo "</tr>";
                                }
                                echo "</table></div>";
                            } else {
                                echo "<div class='alert'>No participants found for this team.</div>";
                            }
                        }
                    } else {
                        echo "<div class='alert'>No teams found matching your search.</div>";
                    }
                }
            } catch (PDOException $e) {
                echo "<div class='alert'>Error: Something went wrong with your search. Please try again.</div>";
            }
            ?>
        </div>
    </div>
</body>

</html>