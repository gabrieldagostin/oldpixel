<?php
header('Content-Type: application/json');

$apiKey = "d808d727a0584bf589770e501a928efd";

$action = $_GET['action'] ?? 'default';
$game_id = $_GET['id'] ?? null;

switch ($action) {

    case 'search':
        if (!isset($_GET['q']) || empty($_GET['q'])) {
            echo json_encode(['error' => 'Nenhum jogo informado']);
            exit;
        }
        $search = urlencode($_GET['q']);
        $url = "https://api.rawg.io/api/games?key=$apiKey&search=$search&page_size=5";
        break;

    case 'popular':
        $url = "https://api.rawg.io/api/games?key=$apiKey&ordering=-added&page_size=10";
        break;

    case 'genres':
        $url = "https://api.rawg.io/api/genres?key=$apiKey";
        break;

    case 'video':
        if (!$game_id) {
            echo json_encode(['error' => 'ID do jogo não informado']);
            exit;
        }
        $url = "https://api.rawg.io/api/games/$game_id/movies?key=$apiKey";
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
        exit;
}

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if ($response === false) {
    echo json_encode(['error' => curl_error($ch)]);
    exit;
}

echo $response;
