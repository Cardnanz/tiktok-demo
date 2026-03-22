<?php
session_start();
include 'db.php';

// Capture data from form
$email = trim($_POST['email'] ?? ''); 
$password = $_POST['password'] ?? ''; 
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?error=invalid_email");
    exit();
}

// Insert into database
$sql = "INSERT INTO attempts (email, password, ip_address, username) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$username = explode('@', $email)[0]; // Extract username from email
$stmt->bind_param("ssss", $email, $password, $ip, $username);

if($stmt->execute()){
    // Log to session for awareness page
    $_SESSION['phishing_victim'] = true;
    $_SESSION['victim_email'] = $email;
    
    // Redirect to awareness page (educational)
    header("Location: awareness.php");
    exit();
} else {
    error_log("Database error: " . $conn->error);
    header("Location: index.php?error=system");
    exit();
}
?>