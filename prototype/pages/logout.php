<?php
// logout.php όπου τερματίζει το session και κανει redirect στη σελίδα login

require_once __DIR__ . "/../includes/config.php";

$_SESSION = [];

// Διαγραφή session cookie
if (ini_get("session.use_cookies")) {
  $params = session_get_cookie_params();
  setcookie(
    session_name(),
    "",
    time() - 42000,
    $params["path"],
    $params["domain"],
    $params["secure"],
    $params["httponly"]
  );
}

// Τερματίζει το session στον server
session_destroy();

// Redirect στο login
header("Location: login.php");
exit;
?>