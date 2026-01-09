<?php
// Enable error reporting (for debugging; remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection parameters
$host = "localhost";
$dbname = "Ajinkya";  // Replace with your actual database name
$user = "postgres";  // Replace with your PostgreSQL username
$password = "Admin@123";  // Replace with your PostgreSQL password

// Create connection
$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

// Check connection
if (!$conn) {
    die("<h3 style='color: red;'>Error: Unable to connect to the database.</h3>");
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate form data
    $name = htmlspecialchars(strip_tags($_POST['name']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $rating = (int) $_POST['rating'];
    $feedback = htmlspecialchars(strip_tags($_POST['feedback']));

    // Validate required fields
    if (empty($name) || empty($email) || empty($rating) || empty($feedback)) {
        die("<h3 style='color: red;'>Error: All fields are required.</h3>");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("<h3 style='color: red;'>Error: Invalid email address.</h3>");
    }

    // Validate rating
    if ($rating < 1 || $rating > 5) {
        die("<h3 style='color: red;'>Error: Rating must be between 1 and 5.</h3>");
    }

    // Insert feedback into the database
    $query = "INSERT INTO feedback (name, email, rating, feedback, submitted_at) VALUES ($1, $2, $3, $4, NOW())";
    $result = pg_query_params($conn, $query, [$name, $email, $rating, $feedback]);

    // Check for successful insertion
    if ($result) {
        echo "<h3 style='color: green;'>Feedback submitted successfully!</h3>";
    } else {
        echo "<h3 style='color: red;'>Error: Failed to submit feedback. Please try again.</h3>";
    }
} else {
    echo "<h3 style='color: red;'>Invalid request method. Please use the form to submit feedback.</h3>";
}

// Close connection
pg_close($conn);
?>
