<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Blood Requests</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>
<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="add_request.php">Make New Request</a><br><br>
</div>
<h2>Blood Requests</h2>


<table border="1" cellpadding="10">
    <tr>
        <th>Patient</th><th>Blood Group</th><th>Units</th><th>Request Date</th><th>Status</th><th>Actions</th>
    </tr>

    <?php
    $q = "SELECT r.*, p.name AS patient_name 
          FROM requests r 
          JOIN patients p ON r.patient_id = p.id 
          ORDER BY r.id DESC";
    $result = mysqli_query($conn, $q);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['patient_name']}</td>
                <td>{$row['blood_group']}</td>
                <td>{$row['units']}</td>
                <td>{$row['request_date']}</td>
                <td>{$row['status']}</td>
                <td>
                    <a href='approve_request.php?id={$row['id']}&action=approve'>Approve</a> |
                    <a href='reject_request.php?id={$row['id']}&action=reject'>Reject</a> |
                    <a href='delete_request.php?id={$row['id']}' onclick=\"return confirm('Are you sure?');\">Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

</body>
</html>
