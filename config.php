<?php
$host = "localhost";     // Usually 'localhost'
$user = "root";        // Default for XAMPP is 'root'
$password = "";            // Default is empty for root
$database = "users_db"; // Replace with your DB name

// Create connection
$conn = new mysqli(hostname: $host, username: $user, password: $password, database: $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


          
?>
