<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update Participant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #111422 0%, #272a52 100%);
            color: #f7faff;
            font-family: 'Orbitron', Arial, sans-serif;
            min-height: 100vh;
        }

        .esport-card {
            background: rgba(24, 28, 50, 0.98);
            max-width: 440px;
            margin: 70px auto;
            border-radius: 20px;
            box-shadow: 0 0 32px 6px #00ffe722;
            padding: 2.2rem 1.9rem 2rem 1.9rem;
        }

        .esport-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 900;
            color: #00ffe7;
            text-shadow: 0 0 14px #00ffe7cc, 0 2px 0 #000;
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
            font-weight: bold;
            letter-spacing: 1px;
        }

        .back-link:hover {
            color: #00ffe7;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="esport-card">
            <div class="esport-title">Update Participant</div>
            <div class="glow-divider"></div>
            <form action="edit_participant.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="firstname" disabled
                        value="<?= htmlspecialchars($participant['firstname']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Surname</label>
                    <input type="text" class="form-control" name="surname" disabled
                        value="<?= htmlspecialchars($participant['surname']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kills</label>
                    <input type="text" class="form-control" name="kills"
                        value="<?= htmlspecialchars($participant['kills']) ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label">Deaths</label>
                    <input type="text" class="form-control" name="deaths"
                        value="<?= htmlspecialchars($participant['deaths']) ?>">
                </div>
                <input type="hidden" name="id" value="<?= htmlspecialchars($participant['id']) ?>">
                <button type="submit" class="esport-btn w-100">Update This Player</button>
            </form>
            <a href="view_participants_edit_delete.php" class="back-link d-block mt-3">&larr; Back to participants
                list</a>
        </div>
    </div>
</body>

</html>