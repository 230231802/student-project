<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $cred = mysqli_real_escape_string($conn, $_POST['credits']);

    $sql = "INSERT INTO courses (course_code, course_name, description, credits) 
            VALUES ('$code', '$name', '$desc', '$cred')";

    if (mysqli_query($conn, $sql)) {
        
        echo "<script>alert('Course Added Successfully!'); window.location='view_courses.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>