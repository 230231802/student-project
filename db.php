<?php
$host = "localhost";
$user = "root";
$pass = ""; // Leave blank for XAMPP default
$dbname = "student_app";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>