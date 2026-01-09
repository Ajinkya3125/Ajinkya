<?php
include 'db_connection.php';

// Fetch statistics
try {
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM grievances");
    $total_grievances = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $pdo->query("SELECT COUNT(*) AS in_progress FROM grievances WHERE status = 'In Progress'");
    $in_progress = $stmt->fetch(PDO::FETCH_ASSOC)['in_progress'];

    $stmt = $pdo->query("SELECT COUNT(*) AS resolved FROM grievances WHERE status = 'Resolved'");
    $resolved = $stmt->fetch(PDO::FETCH_ASSOC)['resolved'];

    $stmt = $pdo->query("SELECT COUNT(*) AS rejected FROM grievances WHERE status = 'Rejected'");
    $rejected = $stmt->fetch(PDO::FETCH_ASSOC)['rejected'];
} catch (PDOException $e) {
    die("Error fetching reports: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Admin Reports</title>
    <style>
        /* Global Styles */
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(to right, #7F00FF, #1e52b9, #bd3bc8);
    margin: 0;
    padding: 0;
    /*background: #f4f4f4;*/
    color: #333;
}

/* Container */
.container {
    width: 60%;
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

/* Report Boxes */
.report-box {
    text-align: center;
    padding: 20px;
    margin: 15px 0;
    border-radius: 10px;
    font-size: 22px;
    font-weight: bold;
    color: white;
    transition: 0.3s;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}

/* Report Box Colors */
.report-box:nth-child(2) {
    background: #007bff; /* Blue - Total */
}

.report-box:nth-child(3) {
    background: #ffcc00; /* Yellow - In Progress */
}

.report-box:nth-child(4) {
    background: #28a745; /* Green - Resolved */
}

.report-box:nth-child(5) {
    background: #dc3545; /* Red - Rejected */
}

/* Hover Effects */
.report-box:hover {
    transform: scale(1.05);
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        width: 90%;
    }
}

    </style>
</head>
<body>

    <div class="container">
        <h2>📊 Admin Reports & Analytics</h2>

        <div class="report-box">
            <h3>📌 Total Grievances</h3>
            <p><?= $total_grievances ?></p>
        </div>

        <div class="report-box">
            <h3>🔄 In Progress</h3>
            <p><?= $in_progress ?></p>
        </div>

        <div class="report-box">
            <h3>✅ Resolved</h3>
            <p><?= $resolved ?></p>
        </div>

        <div class="report-box">
            <h3>❌ Rejected</h3>
            <p><?= $rejected ?></p>
        </div>

    </div>

</body>
</html>
