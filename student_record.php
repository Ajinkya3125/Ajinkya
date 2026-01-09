<?php
include 'db_connection.php';

$grievances = [];

// Check if a search request is made
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_id'])) {
    $student_id = $_POST['student_id'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM grievances WHERE student_id = ? ORDER BY submitted_at DESC");
        $stmt->execute([$student_id]);
        $grievances = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error fetching records: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📜 Student Grievance Records</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            /*background: #f4f4f4;*/
            background: linear-gradient(to right, #7F00FF, #1e52b9, #bd3bc8);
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

        h2 {
            text-align: center;
            background: linear-gradient(90deg, #ff6600, #ff0066);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        form {
            text-align: center;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 80%;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 5px;
        }

        button {
            background: linear-gradient(90deg, #007bff, #0056b3);
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(90deg, #0056b3, #007bff);
        }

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

        .status {
            font-size: 16px;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        .status[data-status="In Progress"] {
            background: #ffc107;
            color: #fff;
        }

        .status[data-status="Resolved"] {
            background: #28a745;
            color: #fff;
        }

        .status[data-status="Rejected"] {
            background: #dc3545;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>🔍 Search Student Grievance Records</h2>

        <form method="POST">
            <label for="student_id">🎓 Enter Student ID:</label>
            <input type="text" name="student_id" required>
            <button type="submit">🔎 Search</button>
        </form>

        <?php if (!empty($grievances)): ?>
            <h3>📜 Grievance Records</h3>
            <table>
                <thead>
                    <tr>
                        <th>📌 ID</th>
                        <th>📑 Type</th>
                        <th>📅 Date Submitted</th>
                        <th>📌 Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grievances as $grievance) : ?>
                        <tr>
                            <td><?= $grievance['id'] ?></td>
                            <td><?= $grievance['grievance_type'] ?></td>
                            <td><?= $grievance['submitted_at'] ?></td>
                            <td class="status" data-status="<?= $grievance['status'] ?>">
                                <?= $grievance['status'] == 'Resolved' ? '✅ Resolved' : $grievance['status'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <p style="text-align:center; color:red;"><strong>No records found for this Student ID.</strong></p>
        <?php endif; ?>
    </div>

</body>
</html>
