<?php

$conn = new mysqli("localhost", "root", "", "funcbook");

$data = json_decode(file_get_contents("php://input"));

$id = $data->id;
$event = $data->event;
$mahal = $data->mahal;
$decoration = $data->decoration;
$makeup = $data->makeup;
$camera = $data->camera;
$food = $data->food;

$conn->query("
UPDATE bookings SET 
event='$event',
mahal='$mahal',
decoration='$decoration',
makeup='$makeup',
camera='$camera',
food='$food'
WHERE id=$id
");

echo "Updated";

?>