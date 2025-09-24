<?php
include "db-connection.php";

session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['email'];      // store email in session
            $_SESSION['fullname'] = $user['fullname']; // store fullname for welcome page

            // Redirect to dashboard or welcome page
            header("Location: welcome.php");
            exit;
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="loginReg.css">
</head>
<body>
    <div class="container">
        <div class="formbox" id="loginform">
            <form method="POST" action="">
                <h2>Login</h2>

                <!-- Display message -->
                <?php if (!empty($message)) { ?>
                    <p style="color:red;"><?= $message; ?></p>
                <?php } ?>

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
                <p>Don't have an account yet? <a href="register.php">Register</a></p>
            </form>
        </div>
    </div>
<script src="script.js"></script>
</body>
</html>
