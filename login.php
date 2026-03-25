<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.html">Home</a>
        <a href="register.php">Register</a>
    </nav>

    <div class="container">
        <form action="login_process.php" method="POST">
            <h2>Login to Portal</h2>
            
            <label>Email Address</label>
            <input type="email" name="email" placeholder="paul@mycput.ac.za" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit" class="btn btn-primary">Login</button>
            
            <p style="text-align: center; margin-top: 15px;">
                Don't have an account? <a href="register.php">Register</a>
            </p>
        </form>
    </div>
</body>
</html>