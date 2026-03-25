<?php
include 'db.php';
session_start();

// 1. Basic Security: You must be logged in to be here
if (!isset($_SESSION['email'])) {
    die("Unauthorized access: Please log in.");
}

$email = $_SESSION['email'];
$uid = $_SESSION['user_id'];

// --- STUDENT ACTION: Deregister Self ---
if (isset($_GET['deregister_self'])) {
    $target_id = mysqli_real_escape_string($conn, $_GET['deregister_self']);
    
    // Safety check: Ensure the student is only deregistering their own ID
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

// --- ADMIN ACTIONS: Requires @cput.ac.za domain ---
$isAdmin = (strpos($email, '@cput.ac.za') !== false && strpos($email, '@mycput.ac.za') === false);

if (!$isAdmin) {
    die("Unauthorized access: Administrative privileges required.");
}

// NEW: Admin Deregistering a Student (Sets status to Not Enrolled)
if (isset($_GET['admin_deregister'])) {
    $id = mysqli_real_escape_string($conn, $_GET['admin_deregister']);
    $sql = "UPDATE students SET course_enrolled = 'Not Enrolled' WHERE student_id = '$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?msg=Deregistered");
    }
}

// Admin deleting a student account entirely
if (isset($_GET['delete_student'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_student']);
    mysqli_query($conn, "DELETE FROM students WHERE student_id = '$id'");
    header("Location: admin_dashboard.php?msg=Removed");
}

// Admin deleting a course from the catalog
// Inside delete.php under the Admin Actions section
if (isset($_GET['delete_course'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_course']);
    
    // Final security check
    if (strpos($_SESSION['email'], '@cput.ac.za') !== false) {
        $sql = "DELETE FROM courses WHERE course_id = '$id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Course deleted successfully.'); window.location='view_courses.php';</script>";
        }
    }
}
?>