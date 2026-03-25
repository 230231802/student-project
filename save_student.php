<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and clean the data from the form
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = mysqli_real_escape_string($conn, $_POST['password']);
    $course = mysqli_real_escape_string($conn, $_POST['course_enrolled']);

    // Insert into the students table
    $sql = "INSERT INTO students (first_name, last_name, email, password, course_enrolled) 
            VALUES ('$fname', '$lname', '$email', '$pass', '$course')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>