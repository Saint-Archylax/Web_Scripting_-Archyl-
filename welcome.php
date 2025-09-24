<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="loginReg.css">
</head>
<body>
    <div class="container">
        <div class="formbox" id="loginform">
            <h2>Welcome <?= htmlspecialchars($_SESSION['fullname']); ?>!</h2>

            <form method="POST" action="logout.php">
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
