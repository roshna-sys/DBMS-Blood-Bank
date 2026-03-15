<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="patient.php">Add Patient</a>
</div>

<div class="content">
    <h2>Register Patient</h2>
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone"><br><br>

        <label>Age:</label><br>
        <input type="number" name="age"><br><br>

        <label>Gender:</label><br>
        <select name="gender">
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select><br><br>

        <label>Blood Group:</label><br>
        <select name="blood_group" required>
            <option>A+</option><option>A-</option><option>B+</option>
            <option>B-</option><option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select><br><br>

        <label>Disease:</label><br>
        <input type="text" name="disease"><br><br>

        <label>Address:</label><br>
        <textarea name="address"></textarea><br><br>

        <button type="submit" name="submit">Add Patient</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $blood_group = $_POST['blood_group'];
        $disease = $_POST['disease'];
        $address = $_POST['address'];

        $query = "INSERT INTO patients (name, email, phone, age, gender, blood_group, disease, address)
                  VALUES ('$name', '$email', '$phone', '$age', '$gender', '$blood_group', '$disease', '$address')";
        if (mysqli_query($conn, $query)) {
            echo "<p>Patient added successfully!</p>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</div>

</body>
</html>