<?php
include 'db_connection.php';

// Fetch all grievances from the database
try {
    // Fetch all grievances
    $stmt = $pdo->query("SELECT * FROM grievances ORDER BY submitted_at DESC");
    $grievances = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch only resolved grievances
    $stmtResolved = $pdo->query("SELECT * FROM grievances WHERE status = 'Resolved' ORDER BY submitted_at DESC");
    $resolvedGrievances = $stmtResolved->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching grievances: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manage Grievances</title>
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

        .container {
            width: 90%;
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

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th,
        td {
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
        .status {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        .status[data-status="In Progress"] {
            background: #ffc107;
            color: white;
        }

        .status[data-status="Resolved"] {
            background: #28a745;
            color: white;
        }

        .status[data-status="Rejected"] {
            background: #dc3545;
            color: white;
        }

        .view-btn,
        .accept-btn,
        .reject-btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            margin: 2px;
            color: white;
        }

        .view-btn {
            background: #007bff;
        }

        .accept-btn {
            background: #28a745;
        }

        .reject-btn {
            background: #dc3545;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>📌 Manage Grievances</h2>

        <!-- Table to Display All Grievances -->
        <table>
            <thead>
                <tr>
                    <th>📌 Grievance ID</th>
                    <th>👤 Student Name</th>
                    <th>📑 Grievance Type</th>
                    <th>📅 Date Submitted</th>
                    <th>📌 Status</th>
                    <th>⚙ Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($grievances) > 0) : ?>
                    <?php foreach ($grievances as $grievance) : ?>
                        <tr>
                            <td><?= $grievance['id'] ?></td>
                            <td><?= $grievance['name'] ?></td>
                            <td><?= $grievance['grievance_type'] ?></td>
                            <td><?= $grievance['submitted_at'] ?></td>
                            <td>
                                <span class="status" data-status="<?= $grievance['status'] ?>">
                                    <?= $grievance['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_grievance.php?id=<?= $grievance['id'] ?>" class="view-btn">👀 View</a>
                                <a href="process_grievance.php?action=accept&id=<?= $grievance['id'] ?>" class="accept-btn">✔ Accept</a>
                                <a href="process_grievance.php?action=reject&id=<?= $grievance['id'] ?>" class="reject-btn">❌ Reject</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">No grievances found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Resolved Grievances Section -->
<h3>✅ Resolved Grievances</h3>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Student Name</th>
        <th>Type</th>
        <th>Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php foreach ($resolvedGrievances as $grievance) : ?>
        <tr>
            <td><?= $grievance['id'] ?></td>
            <td><?= $grievance['name'] ?></td>
            <td><?= $grievance['grievance_type'] ?></td>
            <td><?= $grievance['submitted_at'] ?></td>
            <td>
                <span class="status" data-status="<?= $grievance['status'] ?>">
                    <?= $grievance['status'] ?>
                </span>
            </td>
            <td>
                <?php if ($grievance['status'] == 'In Progress') : ?>
                    <!-- Mark as Resolved Button (Yellow) -->
                    <form method="post" action="manage_grievance.php">
                        <input type="hidden" name="grievance_id" value="<?= $grievance['id'] ?>">
                        <button type="submit" name="resolve" style="background-color: #ffc107; color: #fff; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer;">✔️ Mark as Resolved</button>
                    </form>
                <?php elseif ($grievance['status'] == 'Resolved') : ?>
                    <!-- Completed Button (Green & Disabled) -->
                    <button disabled style="background-color: #28a745; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: not-allowed;">✅ Completed</button>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
    </div>

</body>

</html>
