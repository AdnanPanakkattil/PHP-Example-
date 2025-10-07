<?php
    include "db.php";
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $role = "user";
        $sql = "INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $password, $phone, $address, $role);
        if (mysqli_stmt_execute($stmt)) {
            echo "Registered Successfully!";
        } else {
            echo "Error!: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Form</title>
    <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background-color: #f0f2f5;
            min-height: 100vh; 
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 2rem;
        }
        .registerdiv {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            margin: 2rem;
        }
        .shoplink {
            display: inline-block;
            text-decoration: none;
            background: linear-gradient(45deg, #6a5acd, #6a5acd);
            color: #fff;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            position: fixed;
            top: 1rem;
            right: 1rem;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .shoplink:hover {
            background: linear-gradient(45deg, #6a5acd, #6a5acd);
            transform: translateY(-2px);
        }
        .registerdiv form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .registerdiv label {
            font-size: 0.9rem;
            color: #333;
            margin-bottom: 0.25rem;
        }
        .registerdiv input,
        .registerdiv textarea {
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            width: 100%;
            transition: border-color 0.3s ease;
        }
        .registerdiv input:focus,
        .registerdiv textarea:focus {
            outline: none;
            border-color: #6a5acd;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
        }

        .registerdiv textarea {
            resize: vertical;
            min-height: 100px;
        }

        .button {
            background: linear-gradient(45deg, #6a5acd, #6a5acd);
            color: #fff;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .button:hover {
            background: linear-gradient(45deg, #6a5acd, #6a5acd);
            transform: translateY(-2px);
        }

    @media (max-width: 600px) {
        .registerdiv {
            margin: 1rem;
            padding: 1.5rem;
        }

        .shoplink {
            top: 0.5rem;
            right: 0.5rem;
            padding: 0.5rem 1rem;
        }
        }
    </style>
</head>
<body>
    <a class="shoplink" href="index.php">Shop</a>
    <div class="registerdiv">
        <form action="register.php" method="post">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your Name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your Email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your Password" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter your Phone Number" required>

            <label for="address">Address</label>
            <textarea id="address" name="address" placeholder="Enter your Address"></textarea>

            <input class="button" type="submit" name="submit" value="Sign Up">
        </form>
    </div>
</body>
</html>