<?php
include 'db_connection.php';  // This should be correct!

if (!isset($pdo)) {
    die("Database connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $student_id = $_POST['student_id'];
    $course = $_POST['course'];
    $class = $_POST['class'];
    $grievance_type = $_POST['grievance_type'];
    $description = $_POST['description'];

    $filePath = null;

    // File Upload Handling
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["file"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $filePath = $targetFilePath;
        }
    }

    // Insert Data into Database
    try {
        $stmt = $pdo->prepare("INSERT INTO grievances (name, email, student_id, course, class, grievance_type, description, file_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $student_id, $course, $class, $grievance_type, $description, $filePath]);

        echo "<script>alert('Grievance Submitted Successfully!'); window.location.href='gv.html';</script>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
