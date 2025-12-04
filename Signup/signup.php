<?php
$db_username = 'root'; 
$db_password = '';
$dbname = 'stockup';
$message = '';
$success = false;

include '../Login/database.php'; 

$firstName = '';
$lastName = '';
$username = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = htmlspecialchars(trim($_POST['first-name']));
    $lastName = htmlspecialchars(trim($_POST['last-name']));
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $confirmPassword = htmlspecialchars(trim($_POST['confirm-password']));

    if ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 8 || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)) {
        $message = "Password must be at least 8 characters long and include at least one number and one symbol.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $conn = mysqli_connect($servername, $db_username, $db_password, $dbname);

        if (mysqli_connect_error()) {
            die("Database connection failed: " . mysqli_connect_error());
        }

        $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Username or email already exists. Please choose another.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, username, email, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $firstName, $lastName, $username, $email, $hashedPassword);

            if ($stmt->execute()) {
                $message = "Registration successful! Welcome, $firstName.";
                $success = true;
                header("Location:../Login/login.php");
                exit(); 
            } else {
                $message = "Error: " . $stmt->error;
            }
        }

        $checkStmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockUP Sign Up</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
        <form id="form" action="" method="post">
            <h1>Sign Up</h1>
            <div class="input-box">
                <label for="first-name">First Name:</label>
                <input type="text" id="first-name" name="first-name" placeholder="Enter your first name" value="<?= htmlspecialchars($firstName); ?>" required>
            </div>
            <div class="input-box">
                <label for="last-name">Last Name:</label>
                <input type="text" id="last-name" name="last-name" placeholder="Enter your last name" value="<?= htmlspecialchars($lastName); ?>" required>
            </div>
            <div class="input-box">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" value="<?= htmlspecialchars($username); ?>" required>
            </div>
            <div class="input-box">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($email); ?>" required>
            </div>
            <div class="input-box">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="input-box">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>
            </div>
            <button type="submit" id="submit" class="btn">Submit</button>
            <div class="notification"><?= htmlspecialchars($message); ?></div>
        </form>
        <p>Already have an account? <a href="../Login/login.php">Login Here</a></p>
    </div>
</body>
</html>
