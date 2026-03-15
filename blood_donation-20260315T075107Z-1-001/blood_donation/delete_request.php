<?php
include("db.php");

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM requests WHERE id=$id");

header("Location: view_requests.php");
?>