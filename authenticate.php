<?php
session_start();
include 'config.php';

$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "SELECT * FROM admins WHERE email=? AND phone=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['admin'] = $email;
    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid Email or Phone!";
    header("Location: login.php");
    exit();
}
