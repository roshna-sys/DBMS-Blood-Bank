<?php
include("db.php");

if (isset($_POST['submit'])) {
    $donor_id = $_POST['donor_id'];
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $date = date('Y-m-d');

    // Insert into donations
    mysqli_query($conn, "INSERT INTO donations_ (donor_id, blood_group, units, date) 
                         VALUES ('$donor_id', '$blood_group', '$units', '$date')");

    // Update blood stock
    mysqli_query($conn, "UPDATE blood_stock SET units = units + $units WHERE blood_group = '$blood_group'");

    // Log movement (optional)
    mysqli_query($conn, "INSERT INTO blood_movement_history (blood_group, units, movement_type, description) 
                         VALUES ('$blood_group', $units, 'IN', 'Donated by Donor ID $donor_id')");

    header("Location: view_donations.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Blood Donation</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="view_donations.php">View Donations</a>
</div>

<div class="content">
    <h2>Add Blood Donation</h2>

    <form method="POST">
        Donor ID: <input type="number" name="donor_id" required><br><br>

        Blood Group:
        <select name="blood_group" required>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
        </select><br><br>

        Units Donated: <input type="number" name="units" required><br><br>

        <button type="submit" name="submit">Add Donation</button>
    </form>
</div>

</body>
</html>