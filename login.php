<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background-color: #232f3e; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #37475a; }
        a { display: block; text-align: center; margin-top: 10px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <a href="#" onclick="redirectTo('signup.php')">Don't have an account? Signup</a>
        <?php
        session_start();
        if (isset($_POST['login'])) {
            include 'db.php';
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $password = $_POST['password'];
            $sql = "SELECT * FROM users WHERE username='$username'";
            $result = $conn->query($sql);
            if ($result->num_rowsapartments for sale > 0) {
                $row = $result->fetch_assoc();
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    echo '<p style="color: green;">Login successful! Redirecting...</p>';
                    echo '<script>setTimeout(() => { redirectTo("dashboard.php"); }, 2000);</script>';
                } else {
                    echo '<p style="color: red;">Invalid password.</p>';
                }
            } else {
                echo '<p style="color: red;">No user found.</p>';
            }
            $conn->close();
        }
        ?>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>