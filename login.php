<?php
// Start session
session_start();

// Dummy student credentials (for demo)
$students = [
    "student1" => "password123",
    "student2" => "abc456"
];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';

    // Validate credentials
    if (isset($students[$username]) && $students[$username] === $password) {
        $_SESSION["username"] = $username;
        echo "<h2>Welcome, $username!</h2>";
    } else {
        echo "<h2>Login failed. Invalid username or password.</h2>";
    }
} else {
    echo "<h2>Access Denied</h2>";
}
?>