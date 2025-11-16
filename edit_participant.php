<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'dbconnect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $id = $_POST['id'];
        $kills = $_POST['kills'];
        $deaths = $_POST['deaths'];

        $sql = "UPDATE participant SET kills = :kills, deaths = :deaths WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':kills', $kills, PDO::PARAM_INT);
        $stmt->bindParam(':deaths', $deaths, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['message'] = "Participant stats updated successfully!";
        header("Location: view_participants_edit_delete.php");
        exit;
    } else {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT * FROM participant WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $participant = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($participant) {
                include "edit_participant_form.php";
            } else {
                echo "<p style='color:red;'>Participant not found.</p>";
                echo "<a href='view_participants_edit_delete.php'>Back to participants list</a>";
            }
        } else {
            echo "<p style='color:red;'>No participant ID provided.</p>";
            echo "<a href='view_participants_edit_delete.php'>Back to participants list</a>";
        }
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>An error occurred. Please try again later.</p>";
    echo "<a href='view_participants_edit_delete.php'>Back to participants list</a>";
}
?>