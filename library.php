<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audiobook Library</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #232f3e; color: white; padding: 20px; text-align: center; }
        nav { background-color: #37475a; padding: 10px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .books { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .book { width: 200px; margin: 15px; text-align: center; }
        .book img { width: 100%; border-radius: 5px; }
        @media (max-width: 768px) { .book { width: 45%; } }
    </style>
</head>
<body>
    <header>
        <h1>Audiobook Library</h1>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
    </nav>
    <div class="container">
        <h2>Available Audiobooks</h2>
        <div class="books">
            <?php
            include 'db.php';
            $category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
            $sql = "SELECT * FROM audiobooks";
            if ($category) $sql .= " WHERE category='$category'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="book">';
                    echo '<img src="' . $row['cover_url'] . '" alt="' . $row['title'] . '">';
                    echo '<h3>' . $row['title'] . '</h3>';
                    echo '<p>' . $row['category'] . '</p>';
                    echo '<button onclick="redirectTo(\'player.php?book_id=' . $row['id'] . '\')">Listen</button>';
                    echo '</div>';
                }
            } else {
                echo 'No audiobooks found.';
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