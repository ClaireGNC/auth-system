<?php
session_start();

// Clears sessions from memory
$_SESSION = [];

// Destroys session cookie from browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// Destroys session file on the server
session_destroy();

// Prevents caching the page when the user clicks the back button
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache"); 
header("Location: index.php");
exit();