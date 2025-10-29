<?php
// Database connection details
$host = "localhost";   // XAMPP default host
$user = "root";        // XAMPP default username
$pass = "";            // leave blank (no password by default)
$dbname = "airline_db"; // your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Optional: Uncomment for debugging connection success
// echo "✅ Database connected successfully!";
