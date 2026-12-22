<?php
session_start();
$error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
    <div class="container"> 
        <div class="form-box" id="register-from">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?= $error ? "<p style='color:red'>$error</p>" : '' ?>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <div class="form-group">
                    <label>Gender:</label>
                    <label><input type="radio" name="gender" value="male" required> Male</label>
                    <label><input type="radio" name="gender" value="female" required> Female</label>
                </div>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="login.php">Login</a></p>
            </form>
    </div>
    </div>
</body>
</html>