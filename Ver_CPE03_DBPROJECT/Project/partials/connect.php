<?php
// Checks if connection was successful... if else  mysqli_connect() returns FALSE if failure.
$con=mysqli_connect('localhost','root','','registration');
if(!$con){
    die(mysqli_error($con));     // If the connection failed, display error message.

}

?>