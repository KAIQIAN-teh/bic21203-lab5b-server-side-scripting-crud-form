<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
$database = new Database();
$db = $database->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $db->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
} elseif (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $stmt = $db->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
}
$db->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>
    <form action="update.php" method="post">
        <label for="matric">Matric</label>
        <input type="text" name="matric" id="matric" value="<?php echo $user['matric']; ?>" readonly><br>

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?php echo $user['name']; ?>" required><br>

        <label for="role">Access Level</label>
        <input type="text" name="role" id="role" value="<?php echo $user['role']; ?>" required><br>

        <input type="submit" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>