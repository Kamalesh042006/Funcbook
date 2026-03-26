<?php

$conn = new mysqli("localhost", "root", "", "funcbook");

$id = $_GET['id'];

$conn->query("DELETE FROM bookings WHERE id=$id");

echo "Deleted";

?>