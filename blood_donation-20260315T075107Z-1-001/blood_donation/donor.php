<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Donor</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <!-- Add other links -->
</div>

<div class="content">
    <h2>Register Donor</h2>
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>id:</label><br>
        <input type="text" name="id" required><br><br>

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

        <label>Address:</label><br>
        <textarea name="address"></textarea><br><br>

        <button type="submit" name="submit">Register</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $blood_group = $_POST['blood_group'];
        $address = $_POST['address'];

        $query = "INSERT INTO donors (name, email, phone, age, gender, blood_group, address) 
                  VALUES ('$name', '$email', '$phone', '$age', '$gender', '$blood_group', '$address')";
        if (mysqli_query($conn, $query)) {
            echo "<p>Donor registered successfully!</p>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</div>

</body>
</html>