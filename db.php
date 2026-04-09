<?php
$conn = new mysqli("localhost:3307", "root", "", "bagpack");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>