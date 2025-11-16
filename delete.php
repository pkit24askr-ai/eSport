<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'dbconnect.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        // Redirect with message
        header("Location: view_participants_edit_delete.php?msg=deleted");
        exit;
    } else {
        header("Location: view_participants_edit_delete.php?msg=noid");
        exit;
    }
} catch (PDOException $e) {
    header("Location: view_participants_edit_delete.php?msg=error");
    exit;
}
?>