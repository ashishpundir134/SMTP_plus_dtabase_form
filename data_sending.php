<?php
include 'db_connection.php';

// Sanitize user input
$name    = mysqli_real_escape_string($con, $_POST['name']);
$email   = mysqli_real_escape_string($con, $_POST['email']);
$subject = mysqli_real_escape_string($con, $_POST['subject']);
$message = mysqli_real_escape_string($con, $_POST['message']);

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<div class='alert alert-danger mt-3'>Invalid email address.</div>";
    $db_success = false;
    exit; // stop script here
}

// Insert into database
$sql = "INSERT INTO contact_messages (name, email, subject, message) 
        VALUES ('$name', '$email', '$subject', '$message')";

if (mysqli_query($con, $sql)) {
    $db_success = true;
} else {
    $db_success = false;
    $db_error = "Database Error: " . mysqli_error($con);
    echo "<div class='alert alert-danger mt-3'>$db_error</div>";
}
?>