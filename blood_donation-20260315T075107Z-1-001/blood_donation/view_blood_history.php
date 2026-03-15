<?php
include("db.php");
?>

<h2>Blood Movement History</h2>
<link rel="stylesheet" href="homestyle.css">

<table border="1" cellpadding="10">
    <tr>
        <th>Date</th>
        <th>Blood Group</th>
        <th>Units</th>
        <th>Movement</th>
        <th>Description</th>
    </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM blood_movement_history ORDER BY moved_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['moved_at']}</td>
            <td>{$row['blood_group']}</td>
            <td>{$row['units']}</td>
            <td>{$row['movement_type']}</td>
            <td>{$row['description']}</td>
          </tr>";
}
?>
</table>