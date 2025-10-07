<?php
session_start();
include "db.php";
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, name, role, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email); 
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['password'] === $password) { 
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_role'] = $row['role'];
            header("Location: index.php"); 
            exit();
            if($_SESSION['user_role'] == "admin"){
                   header("Location: admin/dashboard.php");
            }
            else{
                echo "dashboard for user";
            }
        } else {
            echo "Wrong password";
        }
    } else {
        echo "No user found with that email.";
    }
    $stmt->close(); 
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            box-sizing: border-box;
        }
        form {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        form h2 {
            margin-bottom: 25px;
            color: #333;
        }
        form input[type="email"],
        form input[type="password"] {
            width: calc(100% - 20px); 
            padding: 12px 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        form input[type="email"]:focus,
        form input[type="password"]:focus {
            border-color: #6a5acd;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }
        form .button {
            background-color: #6a5acd;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        form .button:hover {
            background-color: #6a5acd;
        }
        form p {
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        form p a {
            color: #6a5acd;
            text-decoration: none;
        }
        form p a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            form {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <form action="login.php" method="post">
        <h2>Login</h2>
        <input type="email"    name="email" placeholder="Enter your Email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <input class="button" type="submit" name="submit" value="Login">
        <p>Don't Register Yet! <a href="register.php">Sign Up</a></p>
    </form>
</body>
</html>