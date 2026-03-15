<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Stock</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="blood_stock.php"></a>
</div>

<div class="content">
    <h2>Blood Stock Overview</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Blood Group</th>
            <th>Units Available</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM blood_stock ORDER BY blood_group");
        while ($row = mysqli_fetch_assoc($result)) {
            $units = $row['units'];
            $alert = ($units < 500) ? "<span style='color:red;'> (Low Stock!)</span>" : "";
            echo "<tr>
                    <td>{$row['blood_group']}</td>
                    <td>{$units} $alert</td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>