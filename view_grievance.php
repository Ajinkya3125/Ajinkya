<?php
include 'db_connection.php';

if (!isset($_GET['id'])) {
    die("Invalid grievance ID.");
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM grievances WHERE id = ?");
    $stmt->execute([$id]);
    $grievance = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching grievance details: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Grievance</title>
    <style> 
    /* Global Styles */
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background: #f4f4f4;
    color: #333;
}

/* Container */
.container {
    width: 50%;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
}

/* Header */
h2 {
    text-align: center;
    background: linear-gradient(90deg, #ff6600, #ff0066);
    color: white;
    padding: 15px;
    border-radius: 10px 10px 0 0;
    margin: -30px -30px 20px -30px;
}

/* Grievance Details */
p {
    font-size: 16px;
    margin-bottom: 10px;
    padding: 10px;
    background: #f9f9f9;
    border-left: 5px solid #ff6600;
    border-radius: 5px;
}

/* File Link */
a {
    color: #007bff;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

a:hover {
    text-decoration: underline;
}

/* Form */
form {
    margin-top: 20px;
    padding: 15px;
    background: #f1f1f1;
    border-radius: 5px;
    text-align: center;
}

/* Checkbox */
input[type="checkbox"] {
    margin-right: 10px;
    transform: scale(1.2);
    cursor: pointer;
}

/* Submit Button */
button {
    background: linear-gradient(90deg, #28a745, #32cd32);
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: linear-gradient(90deg, #32cd32, #28a745);
    transform: scale(1.05);
}

    </style>
</head>
<body>

    <div class="container">
        <h2>Grievance Details</h2>
        <p><strong>Name:</strong> <?= $grievance['name'] ?></p>
        <p><strong>Email:</strong> <?= $grievance['email'] ?></p>
        <p><strong>Student ID:</strong> <?= $grievance['student_id'] ?></p>
        <p><strong>Grievance Type:</strong> <?= $grievance['grievance_type'] ?></p>
        <p><strong>Description:</strong> <?= $grievance['description'] ?></p>
        <p><strong>Status:</strong> <?= $grievance['status'] ?></p>

        <?php if ($grievance['file_path']) : ?>
            <p><strong>Attached File:</strong> <a href="<?= $grievance['file_path'] ?>" target="_blank">View File</a></p>
        <?php endif; ?>

        <form action="resolve_grievance.php" method="POST">
            <input type="hidden" name="id" value="<?= $grievance['id'] ?>">
            <label>
                <input type="checkbox" name="confirm" required> I confirm that this grievance has been resolved.
            </label>
            <br><br>
            <button type="submit">Mark as Resolved</button>
        </form>
    </div>

</body>
</html>