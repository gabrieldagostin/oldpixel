<?php
session_start();
require_once('../config/config.php');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <title>🕹️Old Pixel - Pesquisa</title>

  <!-- Bootstrap core CSS -->
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="../assets/css/fontawesome.css">
  <link rel="stylesheet" href="../assets/css/templatemo-cyborg-gaming.css">
  <link rel="stylesheet" href="../assets/css/owl.css">
  <link rel="stylesheet" href="../assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
  <link rel="stylesheet" href="../assets/css/custom.css">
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
            <a href="../index.php" class="logo">
              <img src="../assets/images/Old.png" alt="OLDPIXEL">
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li><a href="../index.php">Início</a></li>
              <li><a href="browse.php" class="active">Pesquisar</a></li>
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
  <!-- ***** Header Area End ***** -->

  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content" style="color:#ffae00">

          <!-- ***** Featured Games Start ***** -->
          <div class="most-popular" style="margin-top: 0px; margin-bottom: 10px;">
            <div class="row">
              <div class="col-lg-12">
                <form method="post" class="form-crud" action="game_page.php"
                  style="border-radius: 20px; padding-top: 50px; position: relative;">
                  <div class="field-crud" style="position: relative;">
                    <input type="text" class="input-field-crud" placeholder="Nome do Jogo" name="inputTitle"
                      autocomplete="off" id="inputTitle" onkeyup="searchTitle()" required />
                    <div id="results" class="sugestoes"></div>
                  </div>
                  <div class="btn-crud">
                    <button type="submit" class="button1-crud">
                      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pesquisar&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </button>
                    <button type="reset" class="button2-crud">Limpar</button>
                  </div>
                  <?php if (isset($_SESSION['erro'])): ?>
                    <div class="text-danger text-center mt-3">
                      <?= $_SESSION['erro'];
                      unset($_SESSION['erro']); ?>
                    </div>
                  <?php endif; ?>
                </form>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-8">
              <div class="featured-games header-text" style="color:#ffae00">
                <div class="heading-section">
                  <h4 style="color:#ffae00">Jogos em Destaque</h4>
                </div>
                <div class="owl-features owl-carousel">

                  <?php
                  $sql = "SELECT 
                          g.id,
                          g.title,
                          g.cover_url,
                          COALESCE(AVG(r.score), 0) AS average_score,
                          COUNT(DISTINCT r.id) AS total_ratings,
                          COUNT(DISTINCT c.id) AS total_comments
                          FROM games g
                          LEFT JOIN ratings r ON g.id = r.game_id
                          LEFT JOIN comments c ON g.id = c.game_id
                          GROUP BY g.id
                          ORDER BY (COUNT(DISTINCT r.id) + COUNT(DISTINCT c.id)) DESC
                          LIMIT 6;";


                  $result = $conn->query($sql);

                  if ($result->num_rows > 0) {
                    while ($game = $result->fetch_assoc()) {
                      echo '<div class="item">
                              <div class="thumb">
                                <img src="' . $game['cover_url'] . '" alt="' . $game['title'] .'" style="max-width: 230px;
                                                                                                        max-height: 150px;
                                                                                                        min-width: 230px;
                                                                                                        min-height: 150px;">
                                  <div class="hover-effect">
                                  </div>
                              </div>
                              <h4>' . $game['title'] .'</h4>
                              <ul>
                                <li><i class="fa fa-star" style="color:#ffae00;"></i>' .round($game["average_score"], 2) . ' / 5' . '</li>
                              </ul>
                            </div>';
                    }
                  }
                  ?>

                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="top-downloaded">
                  <div class="heading-section">
                    <h4 style="color:#ffae00">Mais Comentados</h4>
                  </div>
                  <ul>
                    <?php
                  $sql = "SELECT 
                          g.id,
                          g.title,
                          g.cover_url,
                          COALESCE(AVG(r.score), 0) AS average_score,
                          COUNT(c.id) AS total_comments
                          FROM games g
                          LEFT JOIN ratings r ON g.id = r.game_id
                          LEFT JOIN comments c ON g.id = c.game_id
                          GROUP BY g.id
                          ORDER BY total_comments DESC
                          LIMIT 3;";

                  $result = $conn->query($sql);

                  if ($result->num_rows > 0) {
                    while ($game = $result->fetch_assoc()) {
                      echo '<li>
                              <img src="' . $game['cover_url'] . '" alt="' . $game['title'] .'" class="templatemo-item">
                              <h4>' . $game['title'] .'</h4>
                              <span><i class="fa fa-star" style="color:#ffae00"></i>' .round($game["average_score"], 2) . ' / 5' . '</span>
                            </li>';
                    }
                  }
                  ?>

                  </ul>

                </div>
              </div>
            </div>
            <!-- ***** Featured Games End ***** -->

          </div>
        </div>
      </div>
    </div>

    <footer>
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <p>
              Copyright © 2025
              <a href="../index.php">Old Pixel Corporations</a>. Todos os direitos reservados.
              <br>Design: <a href="https://templatemo.com" target="_blank">TemplateMo</a> |
              Distribuído por <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
            </p>
          </div>
        </div>
      </div>
    </footer>

    <!-- Scripts -->
    <script src="../assets/js/searchTitle.js"></script>
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/isotope.min.js"></script>
    <script src="../assets/js/owl-carousel.js"></script>
    <script src="../assets/js/tabs.js"></script>
    <script src="../assets/js/popup.js"></script>
    <script src="../assets/js/custom.js"></script>

</body>

</html>