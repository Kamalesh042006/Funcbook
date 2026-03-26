<?php
$conn = new mysqli("localhost", "root", "", "funcbook");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    header("Location: ../frontend/event.html");
} else {
    echo "Login Failed ❌";
}

$conn->close();
?>