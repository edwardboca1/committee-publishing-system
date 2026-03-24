<?php
// start the php session just in case
session_start();

// remove all the session variables
session_unset();
// destroy the session 
session_destroy();

// redirect the user to the home page
header("Location: index.php");
// ALWAYS exit after redirect
exit;                    
?>
