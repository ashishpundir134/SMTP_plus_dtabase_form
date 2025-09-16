<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "contact_db";

// Create connection
$con = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
