<?php 
include 'db.php'; 
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$isAdmin = (strpos($email, '@cput.ac.za') !== false && strpos($email, '@mycput.ac.za') === false);

$result = mysqli_query($conn, "SELECT * FROM courses");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.html">Home</a>
        <?php if ($isAdmin): ?>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="courses.php">Add Course</a>
        <?php else: ?>
            <a href="student_dashboard.php">My Profile</a>
        <?php endif; ?>
        <a href="login.php" class="btn-logout">Logout</a>
    </nav>

    <div class="container">
        <h2>Available Course List</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Credits</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['course_id']; ?></td>
                    <td><?php echo $row['course_code']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['credits']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: center;">
            <?php if ($isAdmin): ?>
                <a href="courses.php" class="btn btn-primary" style="text-decoration:none;">+ Add New Course</a>
            <?php else: ?>
                <p>Contact the registrar to change your enrollment.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>