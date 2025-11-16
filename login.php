<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <?php
    include 'dbconnect.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        try {
            $conn = new PDO("mysql:localhost=$servername;dbname=$database", $username, $password); // building a new connection object
            // set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // do login magic here
            //do not use any hashing (plain text password comparison)
            // Table structure for table `user`
            // CREATE TABLE `user` (
            //   `id` int(11) NOT NULL,
            //   `username` varchar(10) NOT NULL,
            //   `password` varchar(15) NOT NULL
            // ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            //
            // INSERT INTO `user` (`id`, `username`, `password`) VALUES
            // (1, 'admin', 'password123');
            // send to admin_menu.php once logged in
    
            // Get the posted username and password
            $input_username = $_POST['username'];
            $input_password = $_POST['password'];

            // Prepare and execute the SQL statement
            $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password");
            $stmt->bindParam(':username', $input_username);
            $stmt->bindParam(':password', $input_password);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // Successful login
                $_SESSION['username'] = $input_username;
                header("Location: admin_menu.php");
                exit();
            } else {
                echo "Invalid username or password.";
            }
        } catch (PDOException $e) {
            echo $e->getMessage(); // error connecting or running the query
        }
    } else {
        header("Location: admin_login.html");
        exit();

    }
    ?>
</body>

</html>