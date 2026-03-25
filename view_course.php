<?php
include 'db.php';
session_start();

// Security: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$email = $_SESSION['email'];

// Identify if the user is a student or admin
$isStudent = (strpos($email, '@mycput.ac.za') !== false || strpos($email, '@gmail.com') !== false);
$isAdmin = (strpos($email, '@cput.ac.za') !== false && !$isStudent);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.html">Home</a>
        <?php if ($isAdmin): ?>
            <a href="admin_dashboard.php">Dashboard</a>
        <?php else: ?>
            <a href="student_dashboard.php">My Profile</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <h2 style="text-align: center;">Available Course Catalog</h2>
        
        <table border="1" style="width:100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background-color: #34495e; color: white;">
                    <th>Code</th>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Credits</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM courses");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                            <td>{$row['course_code']}</td>
                            <td>{$row['course_name']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['credits']}</td>
                            <td>";
                    
                    if ($isStudent) {
                        // Enroll button for students
                        echo "<a href='enroll_process.php?course_name=" . urlencode($row['course_name']) . "' 
                                 class='btn' style='background-color: #27ae60; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px;'>
                                 Enroll
                              </a>";
                    } elseif ($isAdmin) {
                        // Delete button for admins
                        echo "<a href='delete.php?delete_course={$row['course_id']}' 
                                 style='background-color: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px;'
                                 onclick=\"return confirm('Delete this course?')\">
                                 Delete
                              </a>";
                    }
                    
                    echo "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>