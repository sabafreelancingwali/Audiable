<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audio Player</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f4f4f4; color: #333; margin: 0; padding: 20px; }
        .player-container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        img { width: 100%; border-radius: 5px; }
        audio { width: 100%; margin: 20px 0; }
        .controls { display: flex; justify-content: space-around; }
        button { padding: 10px 20px; background-color: #232f3e; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #37475a; }
        select { padding: 10px; }
    </style>
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        echo '<script>redirectTo("login.php");</script>';
        exit;
    }
    $book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
    if ($book_id == 0) {
        echo 'Invalid book ID.';
        exit;
    }
    include 'db.php';
    $sql = "SELECT * FROM audiobooks WHERE id=$book_id";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        echo 'Book not found.';
        exit;
    }
    $book = $result->fetch_assoc();

    // Get progress
    $user_id = $_SESSION['user_id'];
    $progress_sql = "SELECT progress FROM user_progress WHERE user_id=$user_id AND book_id=$book_id";
    $progress_result = $conn->query($progress_sql);
    $initial_progress = $progress_result->num_rows > 0 ? $progress_result->fetch_assoc()['progress'] : 0;

    // Save to library button
    if (isset($_POST['save_book'])) {
        $save_sql = "INSERT IGNORE INTO user_saved (user_id, book_id) VALUES ($user_id, $book_id)";
        $conn->query($save_sql);
    }
    $conn->close();
    ?>
    <div class="player-container">
        <img src="<?php echo $book['cover_url']; ?>" alt="<?php echo $book['title']; ?>">
        <h2><?php echo $book['title']; ?> by <?php echo $book['author']; ?></h2>
        <audio id="audioPlayer" src="<?php echo $book['audio_url']; ?>"></audio>
        <div class="controls">
            <button onclick="playPause()">Play/Pause</button>
            <button onclick="rewind()">Rewind 10s</button>
            <button onclick="forward()">Forward 10s</button>
            <select id="speed" onchange="changeSpeed()">
                <option value="1">1x</option>
                <option value="1.5">1.5x</option>
                <option value="2">2x</option>
            </select>
        </div>
        <form method="POST">
            <button type="submit" name="save_book">Save to Library</button>
        </form>
        <a href="#" onclick="redirectTo('dashboard.php')">Back to Dashboard</a>
    </div>
    <script>
        const audio = document.getElementById('audioPlayer');
        audio.currentTime = <?php echo $initial_progress; ?>;
        let interval;

        function playPause() {
            if (audio.paused) {
                audio.play();
                interval = setInterval(saveProgress, 5000); // Save every 5s
            } else {
                audio.pause();
                clearInterval(interval);
                saveProgress();
            }
        }

        function rewind() { audio.currentTime -= 10; }
        function forward() { audio.currentTime += 10; }
        function changeSpeed() {
            audio.playbackRate = document.getElementById('speed').value;
        }

        function saveProgress() {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "save_progress.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.send("book_id=<?php echo $book_id; ?>&progress=" + audio.currentTime);
        }

        window.onbeforeunload = saveProgress;
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>