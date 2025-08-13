<?php
include 'config.php';

$sql = "SELECT email FROM users WHERE id = 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Email: " . $row['email'];
} else {
    echo "No results found";
}

$conn->close(); // close only when done
?>
    