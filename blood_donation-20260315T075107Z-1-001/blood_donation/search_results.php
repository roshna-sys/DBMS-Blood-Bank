<?php
include("db.php");
$location = $_GET['location'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<h2>Blood Availability in "<?= htmlspecialchars($location) ?>"</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Donor Name</th>
        <th>Blood Group</th>
        <th>Phone</th>
        <th>Address</th>
    </tr>

    <?php
    // Search based on the address column now
    $query = "SELECT name, blood_group, phone, address FROM donors WHERE address LIKE '%$location%'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['address']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No donors found at this address.</td></tr>";
    }
    ?>
</table>

</body>
</html>