<?php
include 'db_connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['student_id'] = $user['id'];
        $_SESSION['student_name'] = $user['name'];
        header("Location: Home_Grievance.html");
        exit();
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <style> 
        /* Global Styles */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #007bff, #6610f2);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Form Container */
form {
    background: white;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0px 12px 30px rgba(0, 0, 0, 0.3);
    width: 380px;
    text-align: center;
    animation: fadeIn 1s ease-in-out;
}

/* Heading */
h2 {
    margin-bottom: 25px;
    font-size: 24px;
    font-weight: bold;
    color: #333;
    background: linear-gradient(90deg, #ff6600, #ff0066);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
}

/* Input Fields */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    outline: none;
    transition: 0.3s ease-in-out;
}

input:focus {
    border-color: #6610f2;
    box-shadow: 0px 0px 8px rgba(102, 16, 242, 0.3);
}

/* Buttons */
button, .register-btn {
    width: 100%;
    padding: 12px;
    font-size: 18px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
    border: none;
}

/* Login Button */
button {
    background: linear-gradient(90deg, #ff6600, #ff0066);
    color: white;
}

button:hover {
    background: linear-gradient(90deg, #ff0066, #ff6600);
    transform: scale(1.05);
}

/* Register Button */
.register-btn {
    background: linear-gradient(90deg, #28a745, #218838);
    color: white;
    margin-top: 10px;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    line-height: 40px;
}

.register-btn:hover {
    background: linear-gradient(90deg, #218838, #28a745);
    transform: scale(1.05);
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    form {
        width: 90%;
    }
}

    </style>
</head>
<body>
    <form method="post">
        <h2>Student Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <a href="student_register.php" class="register-btn">Register</a> <!-- Register Button -->
    </form>
</body>
</html>
