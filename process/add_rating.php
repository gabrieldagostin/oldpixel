<?php
session_start();
require_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'];
    $game_id = $_POST['game_id'];
    $user_id = $_SESSION['id'];
    $_SESSION['rating'] = $rating;

    $sql = "INSERT INTO ratings (user_id, game_id, score) VALUES ($user_id, $game_id, $rating)
            ON DUPLICATE KEY UPDATE score=$rating";
    if ($conn->query($sql)) {
        header('Location: ../pages/game_page.php');
    }
    exit;
}
?>