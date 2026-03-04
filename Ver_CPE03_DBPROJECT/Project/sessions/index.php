<?php
//Starts the Php session.
session_start();
$_SESSION['username']="Roji"; //"username" session is set to "Roji".
$_SESSION['email']="RojiYu@gmail.com"; // "" email session 
echo "Session variables are set";
// done after successfully logging in.

?>