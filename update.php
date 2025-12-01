<?php
session_start();

// Only allow logged-in users
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lab_5b");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the matric from URL
if (!isset($_GET['matric'])) {
    header("Location: users_list.php");
    exit;
}

$matric = $_GET['matric'];
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name='$name', role='$role' WHERE matric='$matric'";
    if ($conn->query($sql) === TRUE) {
        $success = "User updated successfully.";
    } else {
        $error = "Error updating user: " . $conn->error;
    }
}

// Fetch current user data
$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"], select {
            width: 100%;
            padding: 8px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
        }
        .error {
            color: red;
        }
        .success {
            color: green;
        }
        p.link {
            text-align: center;
            margin-top: 10px;
        }
        p.link a {
            color: #007BFF;
            text-decoration: none;
        }
        p.link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Update User</h2>

    <?php
    if ($error != "") echo "<p class='message error'>$error</p>";
    if ($success != "") echo "<p class='message success'>$success</p>";
    ?>

    <form method="post">
        <label>Matric:</label>
        <input type="text" value="<?php echo $user['matric']; ?>" disabled>

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="student" <?php if($user['role']=='student') echo 'selected'; ?>>Student</option>
            <option value="lecturer" <?php if($user['role']=='lecturer') echo 'selected'; ?>>Lecturer</option>
        </select>

        <button type="submit">Update</button>
    </form>

    <p class="link"><a href="users_list.php">Back to Users List</a></p>
</div>
</body>
</html>
