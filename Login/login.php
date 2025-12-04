<?php
include 'database.php'; 
session_start();

$error_message = '';
$username = '';  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (empty($username) || empty($password)) {
        $error_message = "Username and password cannot be empty.";
    } else {
        
        $stmt = $conn2->prepare("SELECT * FROM users WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['ID']; 

                header("Location: ../Dashboard/Dashboard.php");
                exit(); 
            } else {
                $error_message = "Invalid credentials.";
            }

            $stmt->close();
        } else {
            $error_message = "Database query error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockUP Login</title>
    <link rel="stylesheet" href="login.css">
    <script>
        // Toggle password visibility
        function togglePassword() {
            var passwordField = document.getElementById("Password");
            var checkbox = document.getElementById("showPassword");

            if (checkbox.checked) {
                passwordField.type = "text"; // Show password
            } else {
                passwordField.type = "password"; // Hide password
            }
        }
    </script>
</head>
<body>
    <div class="wrapper">
        <form id="form" action="" method="post">
            <h1>Login</h1>
            <div class="input-box">
                <label for="Username">Username:</label>
                <input type="text" placeholder="Enter your username" required name="username" id="Username" value="<?= htmlspecialchars($username); ?>">
            </div>
            <div class="input-box">
                <label for="Password">Password:</label>
                <input type="password" placeholder="Enter your password" required name="password" id="Password">
            </div>
            <div class="remember-forgot">
                <label>
                    <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password
                </label>
                <a href="#">Forgot Password?</a>
            </div>
            <button class="try" type="submit" id="submit">Login</button>
            <div class="Register-link">
                <p>Don't have an account? <a href="../Signup/signup.php">Register</a></p>
            </div>
            <?php if (!empty($error_message)): ?>
                <div class="notification">
                    <?= htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
