<?php
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

/* Encrypt password */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

/* Check if user already exists */
$check = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($check);

if ($result->num_rows > 0) {
    echo "Username already exists";
    exit();
}

/* Insert new user */
$sql = "INSERT INTO users (username, password, role)
        VALUES ('$username', '$hashedPassword', '$role')";

if ($conn->query($sql)) {
    echo "Registration successful <a href='index.html'>Login</a>";
} else {
    echo "Error occurred";
}
?>
