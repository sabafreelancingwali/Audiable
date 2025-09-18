<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audiobook Platform - Homepage</title>
    <style>
        /* Internal CSS - Professional, real-looking design */
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #232f3e; color: white; padding: 20px; text-align: center; }
        header h1 { margin: 0; font-size: 2.5em; }
        nav { background-color: #37475a; padding: 10px; }
        nav a { color: white; text-decoration: none; margin: 0 15px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .featured { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .book { width: 200px; margin: 15px; text-align: center; }
        .book img { width: 100%; height: auto; border-radius: 5px; }
        .book h3 { margin: 10px 0 5px; }
        .categories { margin-top: 40px; }
        .categories ul { list-style: none; padding: 0; display: flex; justify-content: center; }
        .categories li { margin: 0 20px; }
        footer { background-color: #232f3e; color: white; text-align: center; padding: 10px; position: fixed; bottom: 0; width: 100%; }
        @media (max-width: 768px) { .book { width: 45%; } .categories ul { flex-direction: column; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Audiobook Platform</h1>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('login.php')">Login</a>
        <a href="#" onclick="redirectTo('signup.php')">Signup</a>
        <a href="#" onclick="redirectTo('library.php')">Library</a>
        <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
    </nav>
    <div class="container">
        <h2>Featured Audiobooks</h2>
        <div class="featured">
            <?php
            include 'db.php';
            $sql = "SELECT * FROM audiobooks LIMIT 4";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="book">';
                    echo '<img src="' . $row['cover_url'] . '" alt="' . $row['title'] . '">';
                    echo '<h3>' . $row['title'] . '</h3>';
                    echo '<p>' . substr($row['description'], 0, 100) . '...</p>';
                    echo '<button onclick="redirectTo(\'player.php?book_id=' . $row['id'] . '\')">Listen</button>';
                    echo '</div>';
                }
            } else {
                echo 'No audiobooks found.';
            }
            $conn->close();
            ?>
        </div>
        <div class="categories">
            <h2>Categories</h2>
            <ul>
                <li><a href="#" onclick="redirectTo('library.php?category=Fiction')">Fiction</a></li>
                <li><a href="#" onclick="redirectTo('library.php?category=Non-Fiction')">Non-Fiction</a></li>
                <li><a href="#" onclick="redirectTo('library.php?category=Self-Development')">Self-Development</a></li>
            </ul>
        </div>
    </div>
    <footer>&copy; 2025 Audiobook Platform</footer>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>