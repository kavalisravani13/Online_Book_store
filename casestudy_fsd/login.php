<?php
session_start();
include("dbconnect.php");

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Get inputs
$username = trim($_POST['name']);
$password = trim($_POST['password']);

// Empty validation
if ($username === "" || $password === "") {
    echo "<script>alert('Please enter both fields'); window.location='login.html';</script>";
    exit;
}

// Prepare SQL
$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE name = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($result && $result->num_rows === 1) {

    $user = $result->fetch_assoc();
    $db_pass = trim($user['password']);  // IMPORTANT FIX

    // Compare passwords
    if ($password === $db_pass) {

        // Store session data
        $_SESSION['username'] = $user['name'];
        $_SESSION['user_id']  = $user['id'];

        echo "<script>
                alert('Login Successful');
                window.location='catalogue.html';
              </script>";
        exit;

    } else {
        echo "<script>alert('Invalid name or password'); window.location='login.html';</script>";
    }

} else {
    echo "<script>alert('Invalid name or password'); window.location='login.html';</script>";
}

$stmt->close();
$conn->close();
?>