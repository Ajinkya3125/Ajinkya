<?php 
include 'db_connection.php';

$status = null;
$grievance = null;

// Student email (Replace this with session-based email retrieval)
$student_email = "sahilkamale82@gmail.com"; // Example email

// Fetch student's grievance history from database using student_email
$stmt = $pdo->prepare("SELECT id, grievance_type, other_details, submitted_at, status FROM grievances WHERE student_email = ?");
$stmt->execute([$student_email]);
$grievances = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check grievance status (if student enters Student ID)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_id'])) {
    $student_id = $_POST['student_id'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM grievances WHERE student_id = ? ORDER BY submitted_at DESC LIMIT 1");
        $stmt->execute([$student_id]);
        $grievance = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($grievance) {
            $status = $grievance['status'] ?: "Pending"; // Fallback to Pending if status is NULL or empty
        } else {
            $status = "No grievance found for this Student ID.";
        }        
    } catch (PDOException $e) {
        die("Error fetching status: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📌 Student Grievance Status</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #7F00FF, #1e52b9, #bd3bc8);
            /*background: #f4f4f4;*/
            color: #333;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Headers */
        h2, h3 {
            text-align: center;
            background: linear-gradient(90deg, #ff6600, #ff0066);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Form */
        form {
            text-align: center;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 80%;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 5px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #ff6600;
        }

        button {
            background: linear-gradient(90deg, #007bff, #0056b3);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: linear-gradient(90deg, #0056b3, #007bff);
            transform: scale(1.05);
        }

        /* Status Box */
        .status-box {
            margin-top: 20px;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            background: #f1f1f1;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background: linear-gradient(90deg, #0066ff, #0099ff);
            color: white;
        }

        tbody tr:hover {
            background: #f1f1f1;
        }

        /* Status Colors */
        .status-box p strong, td.status {
            font-size: 16px;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        td.status[data-status="In Progress"], .status-box p strong[data-status="In Progress"] {
            background: #ffc107;
            color: #fff;
        }

        td.status[data-status="Resolved"], .status-box p strong[data-status="Resolved"] {
            background: #28a745;
            color: #fff;
        }

        td.status[data-status="Rejected"], .status-box p strong[data-status="Rejected"] {
            background: #dc3545;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }

            input[type="text"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>🔍 Check Your Grievance Status</h2>

        <!-- Status Search Form -->
        <form method="POST">
            <label for="student_id">🎓 Enter Your Student ID:</label>
            <input type="text" name="student_id" required>
            <button type="submit">🔎 Check Status</button>
        </form>

        <!-- Display Grievance Status -->
        <?php if ($status !== null): ?>
            <div class="status-box">
                <h3>📊 Latest Grievance Status:</h3>
                <p><strong data-status="<?= $status ?>"><?= $status ?></strong></p>
                
                <?php if ($grievance): ?>
                    <p><strong>📌 Grievance Type:</strong> 
                        <?= $grievance['grievance_type'] == 'Other' ? $grievance['other_details'] : $grievance['grievance_type'] ?>
                    </p>
                    <p><strong>📅 Date Submitted:</strong> <?= $grievance['submitted_at'] ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    
    </div>

</body>
</html>
