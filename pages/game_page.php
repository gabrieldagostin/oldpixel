<?php
session_start();
require_once('../config/config.php');

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

$row = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['inputTitle'];

    $sql = "SELECT * FROM games WHERE title = '$title';";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }

    $id = $row['id'];

    $rawg_id = $row['rawg_id'];

    $sql1 = "SELECT * FROM game_genre WHERE game_id = '$id';";
    $result = $conn->query($sql1);
    if ($result->num_rows > 0) {
        while ($rowg = $result->fetch_assoc()) {
            $genres_id[] = $rowg['genre_id'];
        }
    }

    if (!empty($genres_id)) {
        foreach ($genres_id as $gid) {
            $sqlGenre = "SELECT name FROM genres WHERE id = '$gid'";
            $resGenre = $conn->query($sqlGenre);
            if ($resGenre->num_rows > 0) {
                $genreNames[] = $resGenre->fetch_assoc()['name'];
            }
        }
    }

    $sql2 = "SELECT * FROM game_platform WHERE game_id = '$id';";
    $result = $conn->query($sql2);
    if ($result->num_rows > 0) {
        while ($rowp = $result->fetch_assoc()) {
            $platforms_id[] = $rowp['platform_id'];
        }
    }

    if (!empty($platforms_id)) {
        foreach ($platforms_id as $pid) {
            $sqlPlat = "SELECT name FROM platforms WHERE id = '$pid'";
            $resPlat = $conn->query($sqlPlat);
            if ($resPlat->num_rows > 0) {
                $platformsNames[] = $resPlat->fetch_assoc()['name'];
            }
        }
    }

    $sql3 = "SELECT * FROM game_publisher WHERE game_id = '$id';";
    $result = $conn->query($sql3);
    if ($result->num_rows > 0) {
        while ($rowpu = $result->fetch_assoc()) {
            $publishers_id[] = $rowpu['publisher_id'];
        }
    }

    if (!empty($publishers_id)) {
        foreach ($publishers_id as $puid) {
            $sqlPub = "SELECT name FROM publishers WHERE id = '$puid'";
            $resPub = $conn->query($sqlPub);
            if ($resPub->num_rows > 0) {
                $publishersNames[] = $resPub->fetch_assoc()['name'];
            }
        }
    }

    $sql4 = "SELECT * FROM game_developer WHERE game_id = '$id';";
    $result = $conn->query($sql4);
    if ($result->num_rows > 0) {
        while ($rowd = $result->fetch_assoc()) {
            $developers_id[] = $rowd['developer_id'];
        }
    }

    if (!empty($developers_id)) {
        foreach ($developers_id as $did) {
            $sqlDev = "SELECT name FROM developers WHERE id = '$did'";
            $resDev = $conn->query($sqlDev);
            if ($resDev->num_rows > 0) {
                $developersNames[] = $resDev->fetch_assoc()['name'];
            }
        }
    }

    $_SESSION['game_data'] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'rawg_id' => $row['rawg_id'],
        'release_date' => $row['release_date'],
        'description' => $row['description'],
        'cover_url' => $row['cover_url'],

        'genres_id' => $genres_id ?? [],
        'genres_names' => $genreNames ?? [],

        'platforms_id' => $platforms_id ?? [],
        'platforms_names' => $platformsNames ?? [],

        'publishers_id' => $publishers_id ?? [],
        'publishers_names' => $publishersNames ?? [],

        'developers_id' => $developers_id ?? [],
        'developers_names' => $developersNames ?? [],
    ];

    $rating = 0;
    $sql5 = "SELECT score FROM ratings WHERE user_id = '{$_SESSION['id']}' AND game_id = '{$_SESSION['game_data']['id']}'";
    $result = $conn->query($sql5);
    if ($result->num_rows > 0) {
        $rating = $result->fetch_assoc()['score'];
        $_SESSION['rating'] = $rating;
    } else {
        $_SESSION['rating'] = $rating;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OldPixel - Game</title>

    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/game_page.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap">
    <link rel="stylesheet" href="../assets/css/fontawesome.css">
    <link rel="stylesheet" href="../assets/css/templatemo-cyborg-gaming.css">
    <link rel="stylesheet" href="../assets/css/owl.css">
    <link rel="stylesheet" href="../assets/css/animate.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/comment.css">
</head>

<body>
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.php" class="logo">
                            <img src="../assets/images/Old.png" alt="">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="../index.php">Início</a></li>
                            <li><a href="browse.php">Pesquisar</a></li>
                            <li><a href="list.php">Listar</a></li>
                            <?php
                            if (isset($_SESSION['logado']) && isset($_SESSION['access_level']) && $_SESSION['access_level'] === "admin"): ?>
                                <li><a href="dashboard.php">Dashboard</a></li>
                            <?php endif; ?>
                            <?php
                            if (!isset($_SESSION['logado'])): ?>
                                <li><a href="login.php">Entrar <img src="../assets/images/profile-header.jpg"></a></li>
                            <?php else: ?>
                                <li><a href="profile.php">Perfil <img src="../assets/images/profile-header.jpg"></a></li>
                            <?php endif; ?>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="page-content">

            <section class="game-hero">
                <div class="game-poster pixel-border">
                    <img src="<?php echo $_SESSION['game_data']['cover_url'] ?>" alt="Cyber Odyssey">
                    <!-- From Uiverse.io by LeonKohli -->
                    <form id="rating-form" action="../process/add_rating.php" method="post">
                        <input type="hidden" name="game_id" value="<?= $_SESSION['game_data']['id'] ?>">

                        <div class="radio">
                            <input id="rating-5" type="radio" name="rating" value="5" <?= ($_SESSION['rating'] == 5) ? 'checked' : '' ?> />
                            <label for="rating-5" title="5 stars">
                                <svg viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z">
                                    </path>
                                </svg>
                            </label>

                            <input id="rating-4" type="radio" name="rating" value="4" <?= ($_SESSION['rating'] == 4) ? 'checked' : '' ?> />
                            <label for="rating-4" title="4 stars">
                                <svg viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z">
                                    </path>
                                </svg>
                            </label>

                            <input id="rating-3" type="radio" name="rating" value="3" <?= ($_SESSION['rating'] == 3) ? 'checked' : '' ?> />
                            <label for="rating-3" title="3 stars">
                                <svg viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z">
                                    </path>
                                </svg>
                            </label>

                            <input id="rating-2" type="radio" name="rating" value="2" <?= ($_SESSION['rating'] == 2) ? 'checked' : '' ?> />
                            <label for="rating-2" title="2 stars">
                                <svg viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z">
                                    </path>
                                </svg>
                            </label>

                            <input id="rating-1" type="radio" name="rating" value="1" <?= ($_SESSION['rating'] == 1) ? 'checked' : '' ?> />
                            <label for="rating-1" title="1 star">
                                <svg viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z">
                                    </path>
                                </svg>
                            </label>
                        </div>
                    </form>
                </div>
                <div class="game-info">
                    <h1 class="game-title pixel-font"><?php echo $_SESSION['game_data']['title'] ?></h1>

                    <div class="game-genres">
                        <?php foreach ($_SESSION['game_data']['genres_names'] as $genre): ?>
                            <span class="genre-tag pixel-font"><?= $genre ?></span>
                        <?php endforeach; ?>
                    </div>
                    <p class="game-description"><?= $_SESSION['game_data']['description'] ?></p>
                    <div class="game-details" style="margin-bottom: 0px;">
                        <div class="detail-item">
                            <div class="detail-label pixel-font">DESENVOLVEDORA</div>
                            <?php foreach ($_SESSION['game_data']['developers_names'] as $developer): ?>
                                <div class="detail-value"><?= $developer ?></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label pixel-font">PUBLICADORA</div>
                            <?php foreach ($_SESSION['game_data']['publishers_names'] as $publisher): ?>
                                <div class="detail-value"><?= $publisher ?></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label pixel-font">LANÇAMENTO</div>
                            <div class="detail-value"><?php echo $_SESSION['game_data']['release_date'] ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label pixel-font">PLATAFORMAS</div>
                            <?php foreach ($_SESSION['game_data']['platforms_names'] as $platform): ?>
                                <div class="detail-value"><?= $platform ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
        </div>
        </section>

        <div class="page-content" style="margin-top: 40px; ">
            <section class="game-video">
                <h2 class="section-title pixel-font">TRAILER OFICIAL</h2>
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Trailer do Jogo" id="game-video"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </section>
        </div>

        <section class="comments-section pixel-border">
            <h2 class="pixel-font" style="padding-bottom: 10px;">COMENTÁRIOS</h2>

            <!-- Formulário -->
            <form action="../process/add_comment.php" method="POST" class="comment-form">
                <input type="hidden" name="game_id" value="<?= $_SESSION['game_data']['id'] ?>">

                <textarea name="comment" class="comment-textarea" placeholder="Escreva seu comentário..."
                    required></textarea>

                <button type="submit" class="pixel-button">Enviar Comentário</button>
            </form>

            <!-- Lista de Comentários -->
            <div class="comments-list">
                <?php
                $sql = "SELECT c.content, c.created_at, u.name 
                        FROM comments c 
                        JOIN users u ON u.id = c.user_id
                        WHERE c.game_id = '{$_SESSION['game_data']['id']}'
                        ORDER BY c.created_at DESC
                        LIMIT 10";

                $res = $conn->query($sql);

                if ($res->num_rows > 0):
                    while ($c = $res->fetch_assoc()):
                        ?>
                        <div class="comment-item pixel-border">
                            <strong style="color: #3A3DFF;"><?= $c['name'] ?></strong>
                            <span class="comment-date"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                            <p><?= $c['content'] ?></p>
                        </div>
                        <?php
                    endwhile;
                else:
                    echo "<p class='pixel-font'>Nenhum comentário ainda. Seja o primeiro!</p>";
                endif;
                ?>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>Copyright © 2025 <a href="../index.php">Old Pixel Corporations</a>. All rights reserved.
                        <br>Design: <a href="https://templatemo.com" target="_blank"
                            title="free CSS templates">TemplateMo</a> Distributed By <a href="https://themewagon.com"
                            target="_blank">ThemeWagon</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (async () => {
    const gameTitle = "<?= addslashes($_SESSION['game_data']['title'] . ' trailer') ?>";
    const url = `https://youtube138.p.rapidapi.com/search/?q=${encodeURIComponent(gameTitle)}&hl=en&gl=US`;
    const options = {
        method: 'GET',
        headers: {
            'x-rapidapi-key': '922d8b23a8msh94eff85f796af31p1fb687jsnb589b3dd2920',
            'x-rapidapi-host': 'youtube138.p.rapidapi.com'
        }
    };

    try {
        const response = await fetch(url, options);
        const data = await response.json();
        console.log(data); // veja a estrutura completa

        // Pega o primeiro vídeo
        if (data.contents && data.contents.length > 0 && data.contents[0].video) {
            const videoId = data.contents[0].video.videoId;
            document.getElementById("game-video").src = `https://www.youtube.com/embed/${videoId}`;
        } else {
            console.warn("Nenhum vídeo encontrado.");
        }
    } catch (err) {
        console.error(err);
    }
})();

    </script>


    <script>
        document.querySelectorAll('#rating-form input[name="rating"]').forEach(input => {
            input.addEventListener('change', () => {

                const form = document.getElementById('rating-form');
                const formData = new FormData(form);

                fetch('../process/add_rating.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.text())
                    .then(data => {
                        console.log("Resposta PHP:", data);
                        location.reload();
                    })
                    .catch(err => console.error('Erro:', err));
            });
        });
    </script>


    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/owl-carousel.js"></script>
    <script src="../assets/js/tabs.js"></script>
    <script src="../assets/js/popup.js"></script>
    <script src="../assets/js/custom.js"></script>
    <script src="../assets/js/script.js"></script>
</body>

</html>