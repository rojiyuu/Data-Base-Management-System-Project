<?php
include 'partials/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $fullName = $_POST["full_name"];
    $age = $_POST["age"];
    $dob = $_POST["dob"];
    $school = $_POST["school"];
    $email = $_POST["email"];

    // Basic Input Validation (Add more robust checks as needed)
    if (empty($username) || empty($fullName) || empty($email)) {
        echo "error: Missing required fields";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "error: Invalid email address";
        exit;
    }
    if (!is_numeric($age) || $age < 0 || $age > 120) {
        echo "error: Invalid age";
        exit;
    }
    if (!strtotime($dob)) { //Check if dob is a valid date
        echo "error: Invalid date of birth";
        exit;
    }

    $stmt = $con->prepare("UPDATE user_data SET full_name=?, age=?, dob=?, school=?, email=? WHERE username=?");
    if ($stmt === false) {
        error_log("Prepare failed: (" . $con->errno . ") " . $con->error); // Log the error
        echo "error: Database preparation error";
        exit;
    }

    $stmt->bind_param("sisss", $fullName, $age, $dob, $school, $email, $username);
    if ($stmt->execute() === false) {
        error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error); // Log the error
        echo "error: Database execution error";
        exit;
    }

    $stmt->close();
    $con->close();
    echo "success";
} else {
    error_log("Invalid request method: " . $_SERVER["REQUEST_METHOD"]); // Log the error
    echo "error: Invalid request method";
}
?>