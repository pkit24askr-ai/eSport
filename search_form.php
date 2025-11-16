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
    <title>Search Participants or Teams</title>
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
            max-width: 500px;
            margin: 70px auto;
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

        label {
            font-weight: 700;
            color: #8f6aff;
            letter-spacing: 1px;
        }

        .form-control,
        .form-control:focus {
            background: #191c2a;
            color: #fff;
            border: 1.5px solid #4ef1ff;
            border-radius: 7px;
            font-family: 'Orbitron', Arial, sans-serif;
            letter-spacing: 1px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px #00ffe7cc;
        }

        .esport-btn {
            background: linear-gradient(90deg, #00ffe7 30%, #8f6aff 100%);
            color: #111;
            border: none;
            font-weight: bold;
            font-size: 1.09rem;
            letter-spacing: 1px;
            border-radius: 9px;
            padding: 0.6rem 0;
            box-shadow: 0 0 8px #00ffe7cc;
            transition: background .18s, color .18s;
        }

        .esport-btn:hover {
            background: linear-gradient(90deg, #8f6aff 20%, #00ffe7 100%);
            color: #fff;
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

        hr {
            border: 0;
            height: 2px;
            background: linear-gradient(90deg, #8f6aff 10%, #00ffe7 90%);
            margin: 2rem 0 1.5rem 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="admin_menu.php" class="back-link d-block mt-4 ms-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Return to Dashboard
        </a>
        <div class="esport-card">
            <div class="esport-title">Search</div>
            <div class="glow-divider"></div>
            <h5 class="text-info mt-2">Search for an Individual Participant</h5>
            <form action="search_result.php" method="POST" class="mb-4">
                <div class="mb-3">
                    <label for="firstname_surname" class="form-label">Participant Firstname or Surname</label>
                    <input type="text" id="firstname_surname" name="firstname_surname" class="form-control" required>
                    <input type="hidden" name="participant" value="1">
                </div>
                <button type="submit" class="esport-btn w-100">Search Participant</button>
            </form>
            <hr>
            <h5 class="text-info">Search for a Team</h5>
            <form action="search_result.php" method="POST">
                <div class="mb-3">
                    <label for="team" class="form-label">Team Name</label>
                    <input type="text" id="team" name="team" class="form-control" required>
                    <input type="hidden" name="participant" value="0">
                </div>
                <button type="submit" class="esport-btn w-100">Search Team</button>
            </form>
        </div>
    </div>
</body>

</html>