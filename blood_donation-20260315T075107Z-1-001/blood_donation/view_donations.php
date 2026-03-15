<?php
include("db.php");
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Donations</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="add_donation.php">Add Donation</a>
</div>

<div class="content">
    <h2>Blood Donations</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Donor ID</th>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Date</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM donations_ ORDER BY date DESC");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['donor_id']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['units']}</td>
                    <td>{$row['date']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
