<?php
$conn = new mysqli("localhost", "root", "", "funcbook");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    die("No data received");
}

$email = "test@gmail.com";

$event = $data['event'];
$mahal = $data['mahal'];
$decoration = $data['decoration'];
$makeup = $data['makeup'];
$camera = $data['camera'];
$food = $data['food'];
$total = $data['total_price'];

// Insert query
$sql = "INSERT INTO bookings (email,event,mahal,decoration,makeup,camera,food,total_price)
VALUES ('$email','$event','$mahal','$decoration','$makeup','$camera','$food','$total')";

if ($conn->query($sql) === TRUE) {
    echo "SUCCESS";
} else {
    echo "ERROR: " . $conn->error;
}
?>