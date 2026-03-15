<?php
// Start session
session_start();

// Include the database connection file
include('1db.php');

if (isset($_POST['login'])) {
    // Get the input data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate the user in the database
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Check if the hashed password matches the entered password
        if (password_verify($password, $user['password'])) {
            // Password is correct, create session
            $_SESSION['user'] = $email;
            header("Location: dashboard.php");
        } else {
            $error_message = "Invalid email or password!";
        }
    } else {
        $error_message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Login</title>
    <link rel="stylesheet" href="lpstyle.css">
</head>
<body>
    <div class="login-container">
        <h2>Login to Blood Donation Portal</h2>

        <?php if (isset($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>



