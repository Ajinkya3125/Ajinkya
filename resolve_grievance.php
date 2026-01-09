<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['confirm'])) {
    $id = $_POST['id'];

    try {
        $stmt = $pdo->prepare("UPDATE grievances SET status = 'Resolved' WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: admin_dashboard.php");
        exit();
    } catch (PDOException $e) {
        die("Error marking grievance as resolved: " . $e->getMessage());
    }
}
?>
