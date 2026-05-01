<?php
session_start();

// If the user is already logged in, redirect them straight to welcome.php
if (isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit();
}

// Retrieve any error messages set by login.php
$errors = isset($_SESSION['login_errors']) ? $_SESSION['login_errors'] : [];

// Clear the errors from the session so they don't show up again on refresh
unset($_SESSION['login_errors']);

// Prevents the browser from caching this page when a user clicks back button
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Auth System</title>
    <link rel="stylesheet" href="css/style-login.css">
</head>

<body>

    <div class="form-container">
        <h2>Sign In</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-banner">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required placeholder="Enter your username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="form-footer">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

</body>
</html>