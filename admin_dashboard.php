<?php 
include 'db.php'; 
session_start(); 

// SECURITY: If not an admin email, kick them out to login
if (!isset($_SESSION['email']) || strpos($_SESSION['email'], '@cput.ac.za') === false || strpos($_SESSION['email'], '@mycput.ac.za') !== false) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <a href="admin_dashboard.php">Admin Home</a>
        <a href="courses.php">Add New Course</a>
        <a href="view_courses.php">View All Courses</a>
        <a href="login.php" class="btn-logout">Logout</a>
    </nav>

    <div class="container">
        <h2>Administrator Control Panel</h2>
        
        <div class="user-card">
            <p>Logged in as: <strong><?php echo $_SESSION['email']; ?></strong></p>
            <p>Status: <span style="color: #27ae60; font-weight: bold;">Full Access</span></p>
        </div>

        <h3>Registered Students List</h3>
        <table border="1" style="width:100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Course Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetching all students from the students table
                $res = mysqli_query($conn, "SELECT * FROM students");
                
                while($row = mysqli_fetch_assoc($res)) {
                    // Determine the status color: Red for Not Enrolled, Green for active
                    $statusColor = ($row['course_enrolled'] == 'Not Enrolled') ? 'red' : 'green';
                    
                    echo "<tr>
                            <td>{$row['student_id']}</td>
                            <td>{$row['first_name']} {$row['last_name']}</td>
                            <td>{$row['email']}</td>
                            <td style='color: $statusColor; font-weight: bold;'>{$row['course_enrolled']}</td>
                            <td>
                                <a href='delete.php?admin_deregister={$row['student_id']}' 
                                   class='btn' style='background-color: #f39c12; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px;'
                                   onclick=\"return confirm('Deregister this student from their course?')\">
                                   Deregister
                                </a>

                                <a href='delete.php?delete_student={$row['student_id']}' 
                                   class='btn' style='background-color: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; margin-left: 5px; font-size: 12px;'
                                   onclick=\"return confirm('PERMANENTLY delete this student account?')\">
                                   Delete
                                </a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>

        <div style="margin-top: 30px; display: flex; gap: 10px; justify-content: center;">
            <a href="courses.php" class="btn btn-primary" style="text-decoration: none; padding: 10px 20px; background-color: #3498db; color: white; border-radius: 5px;">Add New Course</a>
            <a href="view_courses.php" class="btn btn-primary" style="text-decoration: none; padding: 10px 20px; background-color: #34495e; color: white; border-radius: 5px;">Manage Courses</a>
        </div>
    </div>

</body>
</html>