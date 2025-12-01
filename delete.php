<?php
session_start();

// Only allow logged-in users
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['matric'])) {
    header("Location: users_list.php");
    exit;
}

$matric = $_GET['matric'];

$conn = new mysqli("localhost", "root", "", "lab_5b");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete the user
$sql = "DELETE FROM users WHERE matric='$matric'";
$conn->query($sql);

$conn->close();

// Redirect back to users list
header("Location: users_list.php");
exit;
