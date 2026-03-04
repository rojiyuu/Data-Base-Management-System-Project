<?php 
session_start(); //Starts the Php session.
session_unset();   // session unset removes all the session variables (storage like, to clear).
session_destroy(); // destroys the session. ends the session and deletes the session data from the server. logout.
echo "<script>window.open('signin.php','_self')</script>";

?>