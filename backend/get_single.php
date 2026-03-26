<?php

$conn = new mysqli("localhost", "root", "", "funcbook");

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM bookings WHERE id=$id");

echo json_encode($result->fetch_assoc());

?>