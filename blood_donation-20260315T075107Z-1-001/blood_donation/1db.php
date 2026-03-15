<?php
// Database connection variables
$host = "localhost";
$username = "root"; // Change to your DB username
$password = ""; // Change to your DB password
$dbname = "blood_donation_db"; 

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
