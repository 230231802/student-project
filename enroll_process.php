<?php
include 'db.php';
session_start();

if (isset($_GET['course_name']) && isset($_SESSION['user_id'])) {
    $course = mysqli_real_escape_string($conn, $_GET['course_name']);
    $uid = $_SESSION['user_id'];

    // Update the student's enrolled course
    $sql = "UPDATE students SET course_enrolled = '$course' WHERE student_id = '$uid'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Successfully enrolled in $course!'); window.location='student_dashboard.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    header("Location: login.php");
}
?>