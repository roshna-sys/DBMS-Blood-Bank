<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Patients</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="patient.php">Add Patient</a>
</div>

<div class="content">
    <h2>Patient List</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th><th>Email</th><th>Phone</th><th>Age</th><th>Gender</th>
            <th>Blood Group</th><th>Disease</th><th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM patients");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['disease']}</td>
                    <td>
                        <a href='edit_patient.php?id={$row['id']}'>Edit</a> |
                        <a href='delete_patient.php?id={$row['id']}' onclick=\"return confirm('Are you sure?');\">Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>