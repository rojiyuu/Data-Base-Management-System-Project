<?php
session_start();
include 'partials/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE profiles.users SET username = ?, email = ? WHERE user_id = ?");
    $stmt->execute([$name, $email, $user_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'username' => $name]); // Use $name directly
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating profile.']);
    }
}
?>