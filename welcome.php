<?php
session_start();

// If session variables aren't set, they aren't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Prevents the browser from caching this page, when a user clicks back button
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
    <title>Welcome | Auth System</title>
    <link rel="stylesheet" href="css/style-welcome.css">
</head>

<body>

    <div class="form-container welcome-box">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>You have successfully logged into the system.</p>

        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

</body>
</html>