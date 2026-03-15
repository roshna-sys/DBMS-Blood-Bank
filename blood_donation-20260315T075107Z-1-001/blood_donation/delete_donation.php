<?php
include("db.php");
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM donations WHERE id=$id");
header("Location: view_donations.php");
?>