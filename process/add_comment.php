<?php
session_start();

require_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $content = $_POST['comment'];
    $game_id = $_POST['game_id'];
    $user_id = $_SESSION['id'];
    

    $sql = "INSERT INTO comments(user_id, game_id, content) VALUES('$user_id', '$game_id', '$content');";

    if ($conn->query($sql)) {
        header("Location: ../pages/game_page.php");
    } else {
        die("Erro: " . $conn -> error);
    }
    exit;
}
?>