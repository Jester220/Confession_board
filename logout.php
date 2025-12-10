<?php
session_start();

//destroy all session data
$_SESSION = array();

//destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

//destroy the session
session_destroy();

//redirect to admin login
header('Location: admin.php');
exit;
?>

