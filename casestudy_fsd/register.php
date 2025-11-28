<?php
session_start();
include("dbconnect.php");

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if form is submitted correctly
if (!isset($_POST['name'], $_POST['password'], $_POST['email'])) {
    die("Form not submitted properly");
}

// Read fields
$name   = trim($_POST['name']);
$pwd    = trim($_POST['password']);
$email  = trim($_POST['email']);
$phone  = trim($_POST['phone']);
$sex    = trim($_POST['sex']);

// Date of birth
$dob = trim($_POST['day']) . "-" . trim($_POST['month']) . "-" . trim($_POST['year']);

// Languages (checkbox)
$lang = "";
if (isset($_POST['lang']) && is_array($_POST['lang'])) {
    $lang = implode(", ", $_POST['lang']);
}

$address = trim($_POST['address']);

// Prepared SQL INSERT
$sql = "INSERT INTO users (name, password, email, phone, sex, dob, languages, address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("ssssssss", $name, $pwd, $email, $phone, $sex, $dob, $lang, $address);

// Execute
if ($stmt->execute()) {
    echo "<script>alert('User registered successfully!'); window.location='login.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>