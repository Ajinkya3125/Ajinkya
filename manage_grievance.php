<?php
include 'db_connection.php';
include 'send_email.php';

if (isset($_POST['accept'])) {
    $grievance_id = $_POST['grievance_id'];

    // Update database to "In Progress"
    $stmt = $pdo->prepare("UPDATE grievances SET status = 'In Progress' WHERE id = ?");
    $stmt->execute([$grievance_id]);

    // Get student email
    $stmt = $pdo->prepare("SELECT student_email FROM grievances WHERE id = ?");
    $stmt->execute([$grievance_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $email = $student['student_email'];
        $subject = "Your Grievance Has Been Accepted!";
        $message = "<p>Dear Student,</p><p>Your grievance has been accepted and is now in progress.</p>";
        sendEmail($email, $subject, $message);
    }

    echo "<script>alert('Grievance Accepted'); window.location='admin_dashboard.php';</script>";
}

if (isset($_POST['reject'])) {
    $grievance_id = $_POST['grievance_id'];

    // Update database to "Rejected"
    $stmt = $pdo->prepare("UPDATE grievances SET status = 'Rejected' WHERE id = ?");
    $stmt->execute([$grievance_id]);

    // Get student email
    $stmt = $pdo->prepare("SELECT student_email FROM grievances WHERE id = ?");
    $stmt->execute([$grievance_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $email = $student['student_email'];
        $subject = "Your Grievance Has Been Rejected";
        $message = "<p>Dear Student,</p><p>Unfortunately, your grievance has been rejected due to its low priority.</p>";
        sendEmail($email, $subject, $message);
    }

    echo "<script>alert('Grievance Rejected'); window.location='admin_dashboard.php';</script>";
}

if (isset($_POST['resolve'])) {
    $grievance_id = $_POST['grievance_id'];

    // Update status in the database
    $stmt = $pdo->prepare("UPDATE grievances SET status = 'Resolved' WHERE id = ?");
    $stmt->execute([$grievance_id]);

    // Get student email
    $stmt = $pdo->prepare("SELECT student_email FROM grievances WHERE id = ?");
    $stmt->execute([$grievance_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $email = $student['student_email'];
        $subject = "Your Grievance Has Been Resolved!";
        $message = "<p>Dear Student,</p><p>Your grievance has been successfully resolved. Thank you for your patience.</p>";
        sendEmail($email, $subject, $message);
    }

    echo "<script>alert('Grievance Marked as Resolved'); window.location='admin_dashboard.php';</script>";
}
?>
