<?php
include 'db_connection.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: stud_ad_login.php");
    exit();
}

// Handle password update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST['new_username'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE admin SET username = ?, password = ? WHERE id = ?");
    if ($stmt->execute([$new_username, $new_password, $_SESSION['admin_id']])) {
        $success_message = "Credentials updated successfully!";
    } else {
        $error_message = "Error updating credentials.";
    }
}

// Fetch admin details
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// If no admin is found, set a default username
$admin_username = $admin ? htmlspecialchars($admin['username']) : "Admin";  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings</title>
    <style> 
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #7F00FF, #1e52b9, #bd3bc8);
            color: #333;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        h2 {
            background: linear-gradient(90deg, #ff6600, #ff0066);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
        }

        input {
            width: 80%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .success {
            color: green;
            font-weight: bold;
            background: #eafbea;
            padding: 10px;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-weight: bold;
            background: #fce4e4;
            padding: 10px;
            border-radius: 5px;
        }

        button {
            background: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .container {
                width: 90%;
            }

            input {
                width: 90%;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Admin Settings</h2>

        <?php if (isset($success_message)) echo "<p class='success'>$success_message</p>"; ?>
        <?php if (isset($error_message)) echo "<p class='error'>$error_message</p>"; ?>

        <form action="admin_settings.php" method="post">
            <label for="new_username">New Username:</label>
            <input type="text" name="new_username" value="<?= $admin_username ?>" required>

            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" required>

            <button type="submit">Update Credentials</button>
        </form>
    </div>

</body>
</html>
