<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<?php
include '../backend/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Mahal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Select Mahal (Venue)</h2>

<?php
$sql = "SELECT * FROM mahal";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
?>

<div style="border:1px solid black; margin:20px; padding:10px;">
    <h3><?php echo $row['name']; ?></h3>
    <p>Location: <?php echo $row['location']; ?></p>
    <p>Price: ₹<?php echo $row['price']; ?></p>

    <img src="../images/<?php echo $row['image']; ?>" width="200">

    <br><br>
    <a href="event.php">
    <button>Back</button>
</a>

<a href="services.php">
    <button>Select</button>
</a>

<a href="../backend/logout.php">
    <button>Logout</button>
</a>
</div>

<?php
}
?>

</body>
</html>