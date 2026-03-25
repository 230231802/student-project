<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // STEP 1: Check the Admin Table
    $admin_check = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email' AND password='$pass'");
    
    if (mysqli_num_rows($admin_check) > 0) {
        $admin = mysqli_fetch_assoc($admin_check);
        $_SESSION['user_id'] = $admin['admin_id'];
        $_SESSION['email'] = $admin['email'];
        $_SESSION['role'] = 'admin'; // Identify as Admin
        header("Location: admin_dashboard.php");
        exit();
    }

    // STEP 2: Check the Student Table
    $student_check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' AND password='$pass'");
    
    if (mysqli_num_rows($student_check) > 0) {
        $student = mysqli_fetch_assoc($student_check);
        $_SESSION['user_id'] = $student['student_id'];
        $_SESSION['email'] = $student['email'];
        $_SESSION['role'] = 'student'; // Identify as Student
        header("Location: student_dashboard.php");
        exit();
    } else {
        // STEP 3: No match found in either table
        echo "<script>alert('Invalid Email or Password. Please try again.'); window.location='login.php';</script>";
    }
}
?>