<?php
session_start();
require_once('config/config.php');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <title>🕹️ OldPixel - Inicio</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-cyborg-gaming.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
  <link rel="stylesheet" href="assets/css/custom.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap">

</head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.php" class="logo">
              <img src="assets/images/Old.png" alt="OLDPIXEL">
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Search Start ***** -->
            <div class="search-input">
              <form method="post" id="search" action="pages/game_page.php">
                <input type="text" placeholder="Pesquise Aqui" id='inputTitle' onkeyup="searchTitle()" required
                  name="inputTitle" autocomplete="off" />
                <div id="results" class="sugestoes" style="color: #FFFFFF;"></div>
                <i class="fa fa-search"></i>
              </form>
            </div>
            <!-- ***** Search End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li><a href="index.php" class="active">Início</a></li>
              <li><a href="pages/browse.php">Pesquisar</a></li>
              <li><a href="pages/list.php">Listar</a></li>
              <?php
              if (isset($_SESSION['logado']) && isset($_SESSION['access_level']) && $_SESSION['access_level'] === "admin"): ?>
                <li><a href="pages/dashboard.php">Dashboard</a></li>
              <?php endif; ?>
              <?php
              if (!isset($_SESSION['logado'])): ?>
                <li><a href="pages/login.php">Entrar <img src="assets/images/profile-header.jpg"></a></li>
              <?php else: ?>
                <li><a href="pages/profile.php">Perfil <img src="assets/images/profile-header.jpg"></a></li>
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
  <!-- ***** Header Area End ***** -->

  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

          <!-- ***** Banner Start ***** -->
          <div class="main-banner">
            <div class="row">
              <div class="col-lg-7">
                <div class="header-text">
                  <h6 class="pixel-font-pages">Bem-Vindo ao Old Pixel</h6>
                  <h4><em>Volte no Tempo e </em>Descubra os Jogos que Fizeram História</h4>
                  <div class="main-button">
                    <a href="pages/browse.php" class="btn-gamer pixel-font-pages">Avalie Agora</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- ***** Banner End ***** -->

          <!-- ***** Most Popular Start ***** -->
          <div class="most-popular">
            <div class="row">
              <div class="col-lg-12">
                <div class="heading-section">
                  <h4 style="color:#ffae00">Os Melhores Jogos Agora</h4>
                </div>
                <div class="row">

                  <?php
                  $sql = "SELECT 
                              g.id,
                              g.title,
                              g.cover_url,
                              g.active, 
                              COALESCE(AVG(r.score), 0) AS average_score, 
                              COUNT(r.id) AS total_ratings
                            FROM games g
                            LEFT JOIN ratings r ON g.id = r.game_id
                            WHERE g.active = true
                            GROUP BY g.id
                            ORDER BY average_score DESC, 
                            total_ratings DESC
                            LIMIT 8";

                  $result = $conn->query($sql);

                  if ($result->num_rows > 0) {
                    while ($game = $result->fetch_assoc()) {
                      echo '
                      <div class="col-lg-3 col-sm-6">
                        <form method="post" action="pages/game_page.php">
                          <div class="item">
                            <img src="' . $game["cover_url"] . '" alt="' . $game["title"] . '" style="max-width: 230px;
                                                                                                      max-height: 150px;
                                                                                                      min-width: 230px;
                                                                                                      min-height: 150px;">
                            <h4 class="game-title">' . $game["title"] . '</h4>
                            <ul>
                              <li><i class="fa fa-star" style="color:#ffae00"></i> ' . round($game["average_score"], 2) . ' / 5</li>
                              </ul>
                            <input type="hidden" name="inputTitle" value="' . $game["title"] . '"> 
                            <br><button class="button1-crud">Avaliar</button>
                          </div>
                        </form>
                      </div>';
                    }
                  } else {
                    echo "Nenhum jogo encontrado.";
                  }
                  ?>

                  <div class="col-lg-12 text-center mt-4">
                    <a href="pages/list.php" class="btn-gamer pixel-font-pages" style="color:#0333cf">Ver mais</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- ***** Most Popular End ***** -->

        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <p>Copyright © 2025 <a href="index.php">Old Pixel Corporations</a>. All rights reserved.
            <br>Design: <a href="https://templatemo.com" target="_blank" title="free CSS templates">TemplateMo</a>
            Distributed By <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
          </p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script>
    function searchTitle() {
      const termo = document.getElementById("inputTitle").value;

      if (termo.length === 0) {
        document.getElementById("results").innerHTML = "";
        return;
      }

      fetch("process/autocompletegame.php?query=" + encodeURIComponent(termo))
        .then(response => response.json())
        .then(data => {
          let sugestoesHTML = "";

          data.forEach(item => {
            const partes = item.split("|");
            const id = partes[0];
            const title = partes[1];

            const titleSafe = title.replace(/'/g, "\\'");

            sugestoesHTML += `
                        <div class="results" onclick="selecionarNome('${titleSafe}')">
                ${title}
                        </div>
                    `;
          });

          document.getElementById("results").innerHTML = sugestoesHTML;
        })
        .catch(err => console.error("Erro:", err));
    }

    function selecionarNome(title) {
      document.getElementById("inputTitle").value = title;
      document.getElementById("results").innerHTML = "";
    }
  </script>
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/tabs.js"></script>
  <script src="assets/js/popup.js"></script>
  <script src="assets/js/custom.js"></script>

</body>

</html>