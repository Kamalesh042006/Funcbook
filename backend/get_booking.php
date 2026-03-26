<?php

$conn = new mysqli("localhost", "root", "", "funcbook");

$result = $conn->query("SELECT * FROM bookings");

$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

?>