<?php
include 'db.php';
session_start();

if (!isset($_SESSION['email'])) {
    die("Unauthorized access: Please log in.");
}

$email = $_SESSION['email'];
$uid = $_SESSION['user_id'];

if (isset($_GET['deregister_self'])) {
    $target_id = mysqli_real_escape_string($conn, $_GET['deregister_self']);
    
    //the student is only deregistering their own ID
    if ($uid == $target_id) {
        $sql = "UPDATE students SET course_enrolled = 'Not Enrolled' WHERE student_id = '$target_id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Deregistered successfully.'); window.location='student_dashboard.php';</script>";
        }
    } else {
        die("Unauthorized: You cannot deregister another student.");
    }
    exit(); 
}

$isAdmin = (strpos($email, '@cput.ac.za') !== false && strpos($email, '@mycput.ac.za') === false);

if (!$isAdmin) {
    die("Unauthorized access: Administrative privileges required.");
}

if (isset($_GET['admin_deregister'])) {
    $id = mysqli_real_escape_string($conn, $_GET['admin_deregister']);
    $sql = "UPDATE students SET course_enrolled = 'Not Enrolled' WHERE student_id = '$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?msg=Deregistered");
    }
}

if (isset($_GET['delete_student'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_student']);
    mysqli_query($conn, "DELETE FROM students WHERE student_id = '$id'");
    header("Location: admin_dashboard.php?msg=Removed");
}

if (isset($_GET['delete_course'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_course']);
    
    if (strpos($_SESSION['email'], '@cput.ac.za') !== false) {
        $sql = "DELETE FROM courses WHERE course_id = '$id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Course deleted successfully.'); window.location='view_courses.php';</script>";
        }
    }
}
?>