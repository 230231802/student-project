<?php
include 'db.php';
session_start();

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// 2. Fetch Student Data (CRITICAL: This must happen before the HTML)
$res = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$uid'");
$student = mysqli_fetch_assoc($res);

// 3. Handle the Case where no student is found
if (!$student) {
    die("Error: Student record not found. Please log in again.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.html">Home</a>
        <a href="view_courses.php">Browse Courses</a>
        <a href="login.php" class="btn-logout">Logout</a>
    </nav>

    <div class="container">
        <h2>Welcome back, <?php echo $student['first_name']; ?>!</h2>
        <p><strong>Full Name:</strong> <?php echo $student['first_name'] . " " . $student['last_name']; ?></p>
        <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
        <p><strong>Enrolled Course:</strong> <span style="color: green;"><?php echo $student['course_enrolled']; ?></span></p>

        <hr>

        <div style="text-align: center; margin-top: 30px;">
            <p>No longer interested in this course?</p>
            
            <a href="delete.php?deregister_self=<?php echo $student['student_id']; ?>" 
               class="btn" 
               style="background-color: #e74c3c; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: inline-block;"
               onclick="return confirm('Are you sure you want to deregister from your current course?')">
               Deregister from Course
            </a>

            <br><br>
            <a href="view_courses.php" style="color: #34495e;">Browse other courses</a>
        </div>
    </div>
</body>
</html>