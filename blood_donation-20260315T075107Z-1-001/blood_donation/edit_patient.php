<?php
include("db.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM patients WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $disease = $_POST['disease'];
    $address = $_POST['address'];

    $query = "UPDATE patients SET name='$name', email='$email', phone='$phone', age='$age', gender='$gender', blood_group='$blood_group', disease='$disease', address='$address' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: view_patients.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient</title>
    <style>
     body {
            margin: 0;
            padding: 0;
            background: url('images/bg2.jpeg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.9); /* semi-transparent background */
            width: 400px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, select, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #e60000;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>

<div class="form-container">
    <form method="POST">
        <h2>Edit Patient</h2>

        <input type="text" name="name" value="<?= $row['name'] ?>" placeholder="Name" required>
        <input type="email" name="email" value="<?= $row['email'] ?>" placeholder="Email" required>
        <input type="text" name="phone" value="<?= $row['phone'] ?>" placeholder="Phone" required>
        <input type="number" name="age" value="<?= $row['age'] ?>" placeholder="Age" required>

        <select name="gender" required>
            <option value="Male" <?= $row['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $row['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
            <option value="Other" <?= $row['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
        </select>

        <select name="blood_group" required>
            <option value="A+" <?= $row['blood_group'] == 'A+' ? 'selected' : '' ?>>A+</option>
            <option value="A-" <?= $row['blood_group'] == 'A-' ? 'selected' : '' ?>>A-</option>
            <option value="B+" <?= $row['blood_group'] == 'B+' ? 'selected' : '' ?>>B+</option>
            <option value="B-" <?= $row['blood_group'] == 'B-' ? 'selected' : '' ?>>B-</option>
            <option value="O+" <?= $row['blood_group'] == 'O+' ? 'selected' : '' ?>>O+</option>
            <option value="O-" <?= $row['blood_group'] == 'O-' ? 'selected' : '' ?>>O-</option>
            <option value="AB+" <?= $row['blood_group'] == 'AB+' ? 'selected' : '' ?>>AB+</option>
            <option value="AB-" <?= $row['blood_group'] == 'AB-' ? 'selected' : '' ?>>AB-</option>
        </select>

        <input type="text" name="disease" value="<?= $row['disease'] ?>" placeholder="Disease" required>

        <textarea name="address" placeholder="Address" rows="4" required><?= $row['address'] ?></textarea>

        <button type="submit" name="update">Update Patient</button>
    </form>
</div>

</body>
</html>
