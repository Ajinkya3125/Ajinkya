<?php
include 'db_connection.php';
session_start();

// Default admin credentials
$default_admin_username = "admin123";
$default_admin_password = "admin@2025";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_or_username = $_POST['email_or_username'];
    $password = $_POST['password'];

    // Check if admin exists in the database
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE id = 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        // Use stored credentials if admin has updated them
        $stored_username = $admin['username'];
        $stored_password = $admin['password'];

        // Verify login details
        if ($email_or_username === $stored_username && password_verify($password, $stored_password)) {
            $_SESSION['admin_id'] = 1;
            header("Location: An.html"); // Redirect admin
            exit();
        }
    } else {
        // If no admin data is found, use default credentials
        if ($email_or_username === $default_admin_username && $password === $default_admin_password) {
            $_SESSION['admin_id'] = 1;
            header("Location: An.html"); // Redirect admin
            exit();
        }
    }

    // Check if it's a student login
    $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->execute([$email_or_username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['student_id'] = $user['id'];
        $_SESSION['student_name'] = $user['name'];
        header("Location: Home_Grievance.html"); // Redirect student
        exit();
    } else {
        echo "<script>alert('Invalid login details');</script>";
    }
}

// Auto-fill details from registration
$auto_email = $_SESSION['auto_fill_email'] ?? "";
$auto_password = $_SESSION['auto_fill_password'] ?? "";

session_unset(); // Clear auto-fill session after use
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
            color:red;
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
        function validateLogin() {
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
        <form method="POST" onsubmit="return validateLogin()">
            <h2>Login</h2>
            <div class="input-box">
                <input type="text" name="email_or_username" placeholder="Email (Student) or Username (Admin)" value="<?= htmlspecialchars($auto_email) ?>" required>
                <i class="fas fa-user"></i>
            </div>
            <div class="input-box">
                <input type="password" id="password" name="password" placeholder="Password" value="<?= htmlspecialchars($auto_password) ?>" required>
                <i class="fas fa-lock"></i>
            </div>
            <button type="submit" class="btn">Login</button>
            <div class="register">
                <p>New here? <a href="student_register.php">Register</a></p>
            </div>
        </form>
    </div>
</body>
</html>
