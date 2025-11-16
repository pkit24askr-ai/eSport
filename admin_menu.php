<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-Sports Admin Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #12141e 0%, #22243a 100%);
            color: #eee;
            font-family: 'Orbitron', 'Segoe UI', Arial, sans-serif;
            letter-spacing: 0.5px;
        }

        .esport-card {
            background: rgba(20, 25, 44, 0.98);
            max-width: 440px;
            margin: 80px auto;
            border-radius: 26px;
            box-shadow: 0 0 24px 4px #0ff2ff33, 0 0 2px #22243a;
            padding: 2.4rem 2.2rem 2rem 2.2rem;
        }

        .esport-title {
            font-size: 2.3rem;
            font-weight: 900;
            text-shadow: 0 0 12px #00ffe7, 0 2px 0 #000;
            color: #00ffe7;
            letter-spacing: 2.5px;
            margin-bottom: 0.7rem;
            text-align: center;
        }

        .glow-divider {
            height: 3px;
            background: linear-gradient(90deg, #00ffe7 10%, #8f6aff 90%);
            border-radius: 2px;
            box-shadow: 0 0 18px #00ffe766;
            margin: 16px 0 20px 0;
        }

        .esport-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .esport-list li {
            margin-bottom: 18px;
        }

        .esport-link {
            display: flex;
            align-items: center;
            background: linear-gradient(90deg, #212c41 80%, #232b3e 100%);
            color: #00ffe7;
            border-radius: 10px;
            padding: 16px 18px;
            font-size: 1.16rem;
            font-weight: 700;
            transition: background 0.25s, color 0.22s, box-shadow 0.22s;
            box-shadow: 0 0 10px 2px #00ffe71a;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .esport-link i {
            margin-right: 12px;
            font-size: 1.25em;
            text-shadow: 0 0 6px #00ffe7cc;
        }

        .esport-link:hover {
            background: linear-gradient(90deg, #232e4c 70%, #00ffe7 110%);
            color: #fff;
            box-shadow: 0 0 24px 4px #00ffe7cc;
        }

        .esport-link.logout {
            color: #ff426a;
        }

        .esport-link.logout:hover {
            background: linear-gradient(90deg, #3b232e 70%, #ff426a 110%);
            color: #fff;
            box-shadow: 0 0 24px 4px #ff426acc;
        }

        @media (max-width: 500px) {
            .esport-card {
                padding: 1.2rem 0.7rem 1.7rem 0.7rem;
            }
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
            text-decoration: underline;
        }

        .back-link i {
            font-size: 1.2em;
            vertical-align: middle;
            text-shadow: 0 0 7px #00ffe7cc;
        }
    </style>
</head>

<body>
    <div class="esport-card">
        <div class="esport-title">Dashboard</div>
        <div class="glow-divider"></div>
        <ul class="esport-list">
            <li>
                <a href="search_form.php" class="esport-link">
                    <i class="fa-solid fa-magnifying-glass"></i> Search for teams or participants
                </a>
            </li>
            <li>
                <a href="view_participants_edit_delete.php" class="esport-link">
                    <i class="fa-solid fa-users-gear"></i> View/Edit/Delete all participants
                </a>
            </li>
            <li>
                <a href="logout.php" class="esport-link logout">
                    <i class="fa-solid fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</body>

</html>