<?php
session_start(); //Starts the Php session.
if(isset($_SESSION['username'])){
    // Checks if the "username"  is set.  
    echo 'Welcome '.$_SESSION['username'];     // If the  user is logged in, displays a welcome message. 
}else{
    echo "Please login to continue";
}
?>