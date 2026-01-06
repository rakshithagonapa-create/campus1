<?php
$conn = new mysqli("localhost", "root", "", "campus"); // ← change name

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
