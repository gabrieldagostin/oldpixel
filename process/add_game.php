<?php
require_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST["nome"];
    $rawgid = $_POST["rawg_id"];

    $generos = isset($_POST["generos"]) ? $_POST["generos"] : [];
    if (!is_array($generos)) {
        $generos = explode(",", $generos);
    }
    $generos = array_map('trim', $generos);

    $plataformas = isset($_POST["plataformas"]) ? $_POST["plataformas"] : [];
    if (!is_array($plataformas)) {
        $plataformas = explode(",", $plataformas);
    }
    $plataformas = array_map('trim', $plataformas);

    $desenvolvedores = isset($_POST["desenvolvedores"]) ? $_POST["desenvolvedores"] : [];
    if (!is_array($desenvolvedores)) {
        $desenvolvedores = explode(",", $desenvolvedores);
    }
    $desenvolvedores = array_map('trim', $desenvolvedores);

    $publishers = isset($_POST["publishers"]) ? $_POST["publishers"] : [];
    if (!is_array($publishers)) {
        $publishers = explode(",", $publishers);
    }
    $publishers = array_map('trim', $publishers);

    $description = $conn->real_escape_string($_POST["description"]);
    $lancamento = $_POST["lancamento"];
    $url_capa = $_POST["url_capa"];
}

$sql = "INSERT INTO games(rawg_id, title, release_date, cover_url, description) VALUES('$rawgid', '$nome', '$lancamento', '$url_capa', '$description');";

if ($conn->query($sql)) {
    $game_id = $conn->insert_id;
} else {
    echo "Erro ao inserir jogo";
}

foreach ($generos as $genero) {
    $genero = $conn->real_escape_string(trim($genero));
    $sql = "INSERT INTO genres (name) VALUES ('$genero') ON DUPLICATE KEY UPDATE name=name";
    
    if ($conn->query($sql)) {
        $result = $conn->query("SELECT id FROM genres WHERE name='$genero'");
        $genre_id = $result->fetch_object()->id;

        $conn->query("INSERT IGNORE INTO game_genre (game_id, genre_id) VALUES ($game_id, $genre_id)");
    } else {
        echo "Erro ao vincular gênero: " . $conn->error;
    }
}


foreach ($plataformas as $plataforma) {
    $plataforma = $conn->real_escape_string(trim($plataforma));
    $sql = "INSERT INTO platforms(name) VALUES ('$plataforma') ON DUPLICATE KEY UPDATE name=name";
    if ($conn->query($sql)) {
        $result = $conn->query("SELECT id FROM platforms WHERE name='$plataforma'");
        $platform_id = $result->fetch_object()->id;
        $sql2 = "INSERT IGNORE INTO game_platform (game_id, platform_id) VALUES ($game_id, $platform_id)";
        if ($conn->query($sql2)) {
        } else {
            echo "Erro ao vincular plataforma: " . $conn->error;
        }
    } else {
        echo "Erro ao cadastrar plataforma: " . $conn->error;
    }
}


foreach ($desenvolvedores as $desenvolvedor) {
    $desenvolvedor = $conn->real_escape_string(trim($desenvolvedor));
    $sql = "INSERT INTO developers(name) VALUES ('$desenvolvedor') ON DUPLICATE KEY UPDATE name=name";
    if ($conn->query($sql)) {
        $result = $conn->query("SELECT id FROM developers WHERE name='$desenvolvedor'");
        $developer_id = $result->fetch_object()->id;
        $sql2 = "INSERT IGNORE INTO game_developer (game_id, developer_id) VALUES ($game_id, $developer_id)";
        if ($conn->query($sql2)) {
        } else {
            echo "Erro ao vincular desenvolvedor: " . $conn->error;
        }
    } else {
        echo "Erro ao cadastrar desenvolvedor: " . $conn->error;
    }
}

foreach ($publishers as $publisher) {
    $publisher = $conn->real_escape_string(trim($publisher));
    $sql = "INSERT INTO publishers(name) VALUES ('$publisher') ON DUPLICATE KEY UPDATE name=name";
    if ($conn->query($sql)) {
        $result = $conn->query("SELECT id FROM publishers WHERE name='$publisher'");
        $publisher_id = $result->fetch_object()->id;
        $sql2 = "INSERT IGNORE INTO game_publisher (game_id, publisher_id) VALUES ($game_id, $publisher_id)";
        if ($conn->query($sql2)) {
        } else {
            echo "Erro ao vincular publisher: " . $conn->error;
        }
    } else {
        echo "Erro ao cadastrar publisher: " . $conn->error;
    }
}

header("Location: ../pages/dashboard.php#sub-game-add");

?>