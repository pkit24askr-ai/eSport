<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register your interest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #111422 0%, #23243d 100%);
            color: #f5f6fa;
            font-family: 'Orbitron', Arial, sans-serif;
        }

        .esport-card {
            background: rgba(22, 25, 33, 0.98);
            max-width: 480px;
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

        .alert {
            border-radius: 8px;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 1.08rem;
        }

        .alert-success {
            background: linear-gradient(90deg, #00ffe7 10%, #8f6aff 80%);
            color: #222;
            border: none;
            box-shadow: 0 0 12px #00ffe7cc;
        }

        .alert-danger {
            background: linear-gradient(90deg, #ff426a 20%, #8f6aff 80%);
            color: #fff;
            border: none;
            box-shadow: 0 0 12px #ff426acc;
        }

        .esport-btn-success {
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

        .esport-btn-success:hover {
            background: linear-gradient(90deg, #8f6aff 20%, #00ffe7 100%);
            color: #fff;
        }

        .esport-btn-back {
            background: linear-gradient(90deg, #8f6aff 30%, #00ffe7 100%);
            color: #222;
            border: none;
            font-weight: bold;
            font-size: 1.09rem;
            letter-spacing: 1px;
            border-radius: 9px;
            padding: 0.6rem 0;
            box-shadow: 0 0 8px #8f6affcc;
            transition: background .18s, color .18s;
        }

        .esport-btn-back:hover {
            background: linear-gradient(90deg, #00ffe7 30%, #8f6aff 100%);
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="esport-card">
            <div class="esport-title">Register your interest</div>
            <div class="glow-divider"></div>
            <?php
            include 'dbconnect.php';
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $firstname = trim($_POST['firstname'] ?? '');
                $surname = trim($_POST['surname'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $terms = isset($_POST['terms']) && $_POST['terms'] === 'yes' ? 1 : 0;
                $errors = [];
                if ($firstname === '')
                    $errors[] = "Firstname is required.";
                if ($surname === '')
                    $errors[] = "Surname is required.";
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
                    $errors[] = "A valid email is required.";
                if (!$terms)
                    $errors[] = "You must accept the terms.";
                if ($errors) {
                    echo '<div class="alert alert-danger"><ul>';
                    foreach ($errors as $err)
                        echo "<li>" . htmlspecialchars($err) . "</li>";
                    echo '</ul></div>';
                    echo '<a href="register_form.html" class="esport-btn-back mt-3 d-block text-center text-decoration-none">Back to form</a>';
                } else {
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$firstname, $surname, $email, $terms]);
                        echo '<div class="alert alert-success">Thank you for registering! We have received your interest.</div>';
                        echo '<a href="index.html" class="esport-btn-success mt-3 d-block text-center text-decoration-none">Back to Home</a>';
                    } catch (PDOException $e) {
                        echo '<div class="alert alert-danger">Error: Something went wrong. Please try again.</div>';
                    }
                }
            } else {
                header("Location: register_form.html");
                exit;
            }
            ?>
        </div>
    </div>
</body>

</html>