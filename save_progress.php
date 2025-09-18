<?php
// save_progress.php
session_start();
if (!isset($_SESSION['user_id'])) exit;
include 'db.php';
$book_id = intval($_POST['book_id']);
$progress = floatval($_POST['progress']);
$user_id = $_SESSION['user_id'];
$sql = "INSERT INTO user_progress (user_id, book_id, progress) VALUES ($user_id, $book_id, $progress) 
        ON DUPLICATE KEY UPDATE progress=$progress";
$conn->query($sql);
$conn->close();
?>