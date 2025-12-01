<?php
require_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['nome'];
    $rawg_id = $_POST['rawg_id'];
    $release_date = (string) $_POST['lancamento'];
    $cover_url = (string) $_POST['url_capa'];
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "UPDATE games SET rawg_id = '$rawg_id', title = '$name', release_date = '$release_date', cover_url = '$cover_url', description = '$description' WHERE id = $id";

    if ($conn -> query($sql)) {
        header("Location: ../pages/dashboard.php#sub-game-update");
    } else {
        echo "Erro ao atualizar " . $conn -> error;
    }
}


?>