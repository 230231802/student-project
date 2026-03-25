<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.html">Home</a>
        <a href="login.php">Login</a>
    </nav>

    <div class="container">
        <form action="save_student.php" method="POST">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email (@mycput.ac.za)" required>
    <input type="password" name="password" placeholder="Password" required>
    
    <select name="course_enrolled">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM courses");
        while($row = mysqli_fetch_assoc($res)) {
            echo "<option value='{$row['course_name']}'>{$row['course_name']}</option>";
        }
        ?>
    </select>
    
    <button type="submit">Register</button>
            <p style="text-align: center; margin-top: 15px;">
                Already registered? <a href="login.php">Login here</a>
            </p>
        </form>
    </div>
</body>
</html>