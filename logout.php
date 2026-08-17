<?php
session_start();

/* clear all session variables */
$_SESSION = array();

/* destroy session */
session_destroy();

/* redirect to main website */
header("Location: index.php");
exit();
?>