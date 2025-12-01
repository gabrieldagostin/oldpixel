<?php
include_once('../config/config.php');

// Pegar o termo da query string
$term = isset($_GET['query']) ? $_GET['query'] : '';

// Array para armazenar sugestões
$sugestoes = [];

// Faz a pesquisa no banco
if (!empty($term)) {
    $sql = "SELECT id, title FROM games WHERE title LIKE '%$term%' LIMIT 10";
    $resultado = $conn->query($sql);
    while ($linha = $resultado->fetch_assoc()) {
        $sugestoes[] = $linha['id'] . "|" . $linha['title'];
    }
}

// Retornar as sugestões como JSON
echo json_encode($sugestoes);
