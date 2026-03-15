<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Make Blood Request</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<h2>Make a Blood Request</h2>

<form method="POST">
    Patient:
    <select name="patient_id" required>
        <option value="">Select Patient</option>
        <?php
        $patients = mysqli_query($conn, "SELECT id, name FROM patients");
        while ($p = mysqli_fetch_assoc($patients)) {
            echo "<option value='{$p['id']}'>{$p['name']}</option>";
        }
        ?>
    </select><br><br>

    Blood Group:
    <select name="blood_group" required>
        <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
        <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
    </select><br><br>

    Units Required:
    <input type="number" name="units" min="1" required><br><br>

    <button type="submit" name="submit">Request Blood</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $patient_id = $_POST['patient_id'];
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];

    $q = "INSERT INTO requests (patient_id, blood_group, units) 
          VALUES ('$patient_id', '$blood_group', '$units')";
    mysqli_query($conn, $q);

    echo "<p>Blood request submitted successfully!</p>";
}
?>

</body>
</html>
