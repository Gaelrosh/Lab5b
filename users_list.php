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

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .table-container {
            background-color: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            padding: 10px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        a.action-link {
            margin-right: 10px;
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }
        a.action-link:hover {
            text-decoration: underline;
        }
        .logout {
            text-align: center;
            margin-top: 15px;
        }
        .logout a {
            text-decoration: none;
            color: #007BFF;
        }
        .logout a:hover {
            text-decoration: underline;
        }
        .center-column {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="table-container">
    <h2>Users Table</h2>

    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Access Level</th>
            <th class="center-column">Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['matric']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['role']; ?></td>
                <td class="center-column">
                    <a class="action-link" href="update.php?matric=<?php echo $row['matric']; ?>">Update</a>
                    <a class="action-link" href="delete.php?matric=<?php echo $row['matric']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <div class="logout">
        <a href="login.php">Logout</a>
    </div>
</div>

</body>
</html>
