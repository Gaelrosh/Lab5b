<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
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
        input[type="text"], input[type="password"], select {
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
        <h2>User Registration</h2>

        <form method="post" action="">
            <label>Matric:</label>
            <input type="text" name="matric" required>

            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="student">Student</option>
                <option value="admin">Lecturer</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $matric = $_POST['matric'];
            $name = $_POST['name'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            $conn = new mysqli("localhost", "root", "", "lab_5b");

            if ($conn->connect_error) {
                die("<p class='message error'>Connection failed: " . $conn->connect_error . "</p>");
            }

            // Check if matric already exists
            $check = "SELECT matric FROM users WHERE matric = '$matric'";
            $result = $conn->query($check);

            if ($result->num_rows > 0) {
                echo "<p class='message error'>Matric already exists. Please use a different one.</p>";
            } else {
                // Hash password before saving
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (matric, name, password, role) 
                        VALUES ('$matric', '$name', '$hashed_password', '$role')";

                if ($conn->query($sql) === TRUE) {
                    echo "<p class='message success'>Registration successful</p>";
                } else {
                    echo "<p class='message error'>Error: " . $conn->error . "</p>";
                }
            }

            $conn->close();
        }
        ?>

        <p class="link">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
