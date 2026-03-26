<?php
session_start();

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Page</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['user_name']; ?> 👋</h2>

<h3>Select Your Event</h3>

<form action="mahal.php">
    <select name="event" required>
        <option value="">--Select Event--</option>
        <option>Marriage</option>
        <option>Birthday</option>
        <option>Reception</option>
    </select>

    <br><br>
    <button type="submit">Next</button>

<a href="../backend/logout.php">
    <button>Logout</button>
</a>
</form>

</body>
</html>