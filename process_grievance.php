<?php
include 'db_connection.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    if ($action === 'accept') {
        $status = 'In Progress';
    } elseif ($action === 'reject') {
        $status = 'Rejected';
    } else {
        die("Invalid action.");
    }

    // Update grievance status
    try {
        $stmt = $pdo->prepare("UPDATE grievances SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);

        if ($action === 'reject') {
            // Fetch student email
            $stmt = $pdo->prepare("SELECT email FROM grievances WHERE id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $email = $result['email'];

            // Send rejection email (Assuming mail() is configured)
            $subject = "Grievance Rejected";
            $message = "Dear Student,\n\nYour grievance has been reviewed and rejected as it does not meet the department's priority criteria.\n\nThank you.";
            $headers = "From: dynamo5792@gmail.com";

            mail($email, $subject, $message, $headers);
        }

        header("Location: admin_dashboard.php");
        exit();
    } catch (PDOException $e) {
        die("Error updating grievance status: " . $e->getMessage());
    }
}
?>
