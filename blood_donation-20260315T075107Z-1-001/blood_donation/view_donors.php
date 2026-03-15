<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Donors</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="donor.php">Add Donor</a>
</div>

<div class="content">
    <h2>Donor List</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th><th>Email</th><th>Phone</th><th>Age</th><th>Gender</th><th>Blood Group</th><th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM donors");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>
                        <a href='edit_donor.php?id={$row['id']}'>Edit</a> | 
                        <a href='delete_donor.php?id={$row['id']}' onclick=\"return confirm('Are you sure?');\">Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>