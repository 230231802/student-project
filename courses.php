<?php 
include 'db.php'; 
session_start(); 

// Security: Only Admins (@cput.ac.za) should reach this page
if (!isset($_SESSION['email']) || strpos($_SESSION['email'], '@cput.ac.za') === false) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="view_courses.php">View All Courses</a>
        <a href="login.php" class="btn-logout">Logout</a>
    </nav>

    <div class="container">
        <form action="save_course.php" method="POST">
            <h2>Add New Course</h2>
            <p style="text-align:center; color: #666;">Enter the details for the new curriculum module.</p>
            
            <label>Course Code</label>
            <input type="text" name="course_code" placeholder="e.g. ITS362G" required>
            
            <label>Course Name</label>
            <input type="text" name="course_name" placeholder="e.g. Information Systems 3" required>
            
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Briefly describe the course outcomes..."></textarea>
            
            <label>Credits</label>
            <input type="number" name="credits" placeholder="e.g. 20" required>
            
            <button type="submit" class="btn btn-primary">Save Course to Database</button>
        </form>
    </div>
</body>
</html>