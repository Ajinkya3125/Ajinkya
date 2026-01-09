<?php
include 'db_connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Server-side validation for password length
    if (strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters long!');</script>";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
        $stmt->execute([$email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            echo "<script>alert('Email already registered! Please use a different email.');</script>";
        } else {
            // If email is unique, insert new student
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO students (name, email, password) VALUES (?, ?, ?)");
            
            if ($stmt->execute([$name, $email, $hashed_password])) {
                // Store user data in session for auto-filling login form
                $_SESSION['auto_fill_email'] = $email;
                $_SESSION['auto_fill_password'] = $password;

                header("Location: stud_ad_login.php"); // Redirect to login
                exit();
            } else {
                echo "<script>alert('Error registering student!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('img/abc.jpg') no-repeat center center/cover;
        }
        .wrapper {
            width: 420px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            text-align: center;
        }
        .wrapper h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }
        .input-box {
            position: relative;
            width: 100%;
            margin: 20px 0;
        }
        .input-box input {
            width: 100%;
            height: 45px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            outline: none;
            background: transparent;
            border-radius: 40px;
            font-size: 16px;
            color: #fff;
            padding: 15px 45px 15px 20px;
        }
        .input-box input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .input-box i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }
        .wrapper .btn {
            width: 100%;
            height: 45px;
            background: linear-gradient(45deg, #ff6600, #ff0066);
            border: none;
            outline: none;
            border-radius: 40px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            font-size: 16px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }
        .wrapper .btn:hover {
            background: linear-gradient(45deg, #ff0066, #ff6600);
            transform: scale(1.05);
        }
        .wrapper .register {
            font-size: 18px;
            margin: 20px 0 15px;
        }
        .register p a {
            color: red;
            text-decoration: none;
            font-weight: 500;
        }
        .register p a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .wrapper {
                width: 90%;
                padding: 20px;
            }
            .wrapper h2 {
                font-size: 28px;
            }
            .input-box input {
                font-size: 14px;
            }
            .wrapper .btn {
                font-size: 14px;
                height: 40px;
            }
        }
    </style>
    <script>
        function validateForm() {
            var password = document.getElementById("password").value;
            if (password.length < 8) {
                alert("Password must be at least 8 characters long!");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="wrapper">
        <form method="POST" onsubmit="return validateForm()">
            <h2>Student Registration</h2>
            <div class="input-box">
                <input type="text" name="name" placeholder="Full Name" required>
                <i class="fas fa-user"></i>
            </div>
            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-box">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>
            <button type="submit" class="btn">Register</button>
            <div class="register">
                <p>Already have an account? <a href="stud_ad_login.php">Login</a></p>
            </div>
        </form>
    </div>
</body>
</html>
