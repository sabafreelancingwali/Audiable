<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #232f3e; color: white; padding: 20px; text-align: center; }
        nav { background-color: #37475a; padding: 10px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .saved-books { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .book { width: 200px; margin: 15px; text-align: center; }
        .book img { width: 100%; border-radius: 5px; }
        @media (max-width: 768px) { .book { width: 45%; } }
    </style>
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        echo '<script>redirectTo("login.php");</script>';
        exit;
    }
    include 'db.php';
    $user_id = $_SESSION['user_id'];
    ?>
    <header>
        <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('library.php')">Library</a>
        <a href="#" onclick="redirectTo('logout.php')">Logout</a>
    </nav>
    <div class="container">
        <h2>Your Saved Audiobooks</h2>
        <div class="saved-books">
            <?php
            $sql = "SELECT a.* , p.progress FROM user_saved us 
                    JOIN audiobooks a ON us.book_id = a.id 
                    LEFT JOIN user_progress p ON us.book_id = p.book_id AND p.user_id = $user_id";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="book">';
                    echo '<img src="' . $row['cover_url'] . '" alt="' . $row['title'] . '">';
                    echo '<h3>' . $row['title'] . '</h3>';
                    echo '<p>Progress: ' . round($row['progress'] / 60) . ' minutes</p>';
                    echo '<button onclick="redirectTo(\'player.php?book_id=' . $row['id'] . '\')">Resume</button>';
                    echo '</div>';
                }
            } else {
                echo 'No saved audiobooks. Go to library to add some.';
            }
            $conn->close();
            ?>
        </div>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>