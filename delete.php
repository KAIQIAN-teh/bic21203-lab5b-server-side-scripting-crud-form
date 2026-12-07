<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';

if (isset($_GET['matric'])) {
    $database = new Database();
    $db = $database->getConnection();

    $matric = $_GET['matric'];
    $stmt = $db->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);

    if ($stmt->execute()) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    $stmt->close();
    $db->close();
}
?>