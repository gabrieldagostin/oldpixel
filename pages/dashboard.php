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
    <link href='https://fonts.googleapis.com/css?family=News+Cycle:400,700' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Lobster" rel="stylesheet" type="text/css">

    <title>🕹️ OldPixel - Dashboard</title>

    <!-- Bootstrap core CSS -->
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../assets/css/fontawesome.css">
    <link rel="stylesheet" href="../assets/css/templatemo-cyborg-gaming.css">
    <link rel="stylesheet" href="../assets/css/owl.css">
    <link rel="stylesheet" href="../assets/css/animate.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../assets/css/custom.css">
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
                                <li><a href="dashboard.php" class="active">Dashboard</a></li>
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
                <div class="page-content">

                    <!-- ***** Banner Start ***** -->
                    <div class="main-banner">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="header-text">
                                    <h6>Bem-Vindo ao Old Pixel</h6>
                                    <h4><em>Volte no Tempo e </em>Descubra os Jogos que Fizeram História</h4>
                                    <div class="main-button">
                                        <a href="browse.php" class="btn-gamer">Avalie Agora</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ***** Banner End ***** -->

                    <div class="most-popular">
                        <div class="row">
                            <div class="col-lg-12">

                                <div class="accordion neon">

                                    <details>
                                        <summary>🎮 Jogos</summary>
                                        <div class="content">

                                            <details class="sub" id="sub-game-add">
                                                <summary>Cadastrar Jogos</summary>
                                                <form method="post" class="form-crud" action="../process/add_game.php">
                                                    <p id="heading-crud">Cadastro</p>
                                                    <div class="field-crud" style="position: relative;">
                                                        <input type="text" class="input-field-crud"
                                                            placeholder="Pesquisar" name="pesquisa" id="searchText"
                                                            autocomplete="off" required />
                                                        <div id="results"></div>
                                                    </div>
                                                    <div class="field-crud"">
                                                        <input type=" text" class="input-field-crud" placeholder="Nome"
                                                        name="nome" id="game-name" autocomplete="off" required />
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="Rawg ID"
                                                name="rawg_id" id="game-rawg-id" autocomplete="off" required />
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="Gêneros"
                                                name="generos" id="game-genres" autocomplete="off" required />
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="Plataformas"
                                                name="plataformas" id="game-platforms" autocomplete="off" required />
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="Desenvolvedores"
                                                name="desenvolvedores" id="game-developers" autocomplete="off"
                                                required />
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="Publicadores"
                                                name="publishers" id="game-publishers" autocomplete="off" required />
                                        </div>
                                        <div class="field-crud">
                                            <textarea class="input-field-crud" placeholder="Descrição"
                                                name="description" id="game-description" autocomplete="off"
                                                required></textarea>
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="Lançamento"
                                                name="lancamento" id="game-released" autocomplete="off" required />
                                        </div>
                                        <div class="field-crud">
                                            <input type="text" class="input-field-crud" placeholder="URL da Capa"
                                                name="url_capa" id="game-cover-url" autocomplete="off" required />
                                        </div>
                                        <div class="btn-crud">
                                            <button type="submit" class="button1-crud">
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cadastrar&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
                                    </details>

                                    <details class="sub" id="sub-game-update">
                                        <summary>Atualizar Jogos</summary>
                                        <?php
                                        require_once('../config/config.php');

                                        $showForm = false;
                                        $row = null;

                                        if (isset($_POST['pesquisar'])) {
                                            $id = (int) $_POST['game_id'];
                                            $sql = "SELECT * FROM games WHERE id = $id";
                                            $result = $conn->query($sql);

                                            if ($result->num_rows > 0) {
                                                $row = $result->fetch_assoc();
                                                $showForm = true;
                                            } else {
                                                echo "<p>Jogo não encontrado</p>";
                                            }
                                        }
                                        ?>

                                        <form method="POST" class="form-crud" style="padding-top:50px;">
                                            <div class="field-crud" style="position: relative;">
                                                <input type="number" class="input-field-crud" placeholder="ID do Jogo"
                                                    name="game_id" required>
                                                <button type="submit" name="pesquisar"
                                                    class="button1-crud">Pesquisar</button>
                                            </div>
                                        </form>

                                        <?php if ($showForm && $row): ?>
                                            <form method="post" class="form-crud" action="../process/update_game.php">
                                                <p id="heading-crud">Atualizar</p>

                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="field-crud">
                                                    <input type="text" class="input-field-crud" placeholder="Nome"
                                                        name="nome" value="<?= htmlspecialchars($row['title']) ?>" required>
                                                </div>

                                                <div class="field-crud">
                                                    <input type="text" class="input-field-crud" placeholder="RAWG ID"
                                                        name="rawg_id" value="<?= htmlspecialchars($row['rawg_id']) ?>"
                                                        required>
                                                </div>

                                                <div class="field-crud">
                                                    <input type="date" class="input-field-crud" placeholder="Lançamento"
                                                        name="lancamento"
                                                        value="<?= htmlspecialchars($row['release_date']) ?>" required>
                                                </div>

                                                <div class="field-crud">
                                                    <input type="text" class="input-field-crud" placeholder="URL da Capa"
                                                        name="url_capa" value="<?= htmlspecialchars($row['cover_url']) ?>"
                                                        required>
                                                </div>

                                                <div class="field-crud">
                                                    <textarea type="text" class="input-field-crud" placeholder="Descrição"
                                                        name="description" required
                                                        style="height: 70px;"><?= htmlspecialchars($row['description']) ?></textarea>
                                                </div>

                                                <div class="btn-crud">
                                                    <button type="submit" class="button1-crud">Atualizar</button>
                                                </div>
                                            </form>
                                        <?php endif; ?>

                                    </details>

                                    <details class="sub" id="sub-game-list">
                                        <summary>Listar Jogos</summary>
                                        <form method="post" class="form-crud">
                                            <p id="heading-crud">Listagem</p>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nome</th>
                                                        <th>Lançamento</th>
                                                        <th>Ativo</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $sql = "SELECT * FROM games ORDER BY id ASC";
                                                    $resultado = $conn->query($sql);
                                                    if ($resultado->num_rows > 0) {
                                                        while ($row = $resultado->fetch_assoc()) {
                                                            echo "<tr>
                                                            <td>{$row['id']}</td>
                                                            <td>{$row['title']}</td>
                                                            <td>{$row['release_date']}</td>
                                                            <td>" . ($row['active'] == 1 ? 'TRUE' : 'FALSE') . "</td>
                                                            </tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4' class='text-center'>Nenhum produto cadastrado</td>
                                                        </tr>
                                                        </tbody>
                                                            </table>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <?php if (isset($_SESSION['erro'])): ?>
                                                <div class="text-danger text-center mt-3">
                                                    <?= $_SESSION['erro'];
                                                    unset($_SESSION['erro']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </form>
                                    </details>

                                    <details class="sub" id="sub-game-del">
                                        <summary>Ativar/Desativar Jogos</summary>
                                        <form method="post" class="form-crud"
                                            action="../process/active_inactive_game.php">
                                            <p id="heading-crud">Ativar/Desativar</p>
                                            <div class="field-crud">
                                                <input type="text" class="input-field-crud" placeholder="ID" name="id"
                                                    autocomplete="off" required />
                                            </div>
                                            <div class="btn-crud">
                                                <button type="submit" class="button1-crud">
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ativar/Desativar&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
                                    </details>

                                    <details class="sub" id="sub-genre-list">
                                        <summary>Listar Gêneros</summary>
                                        <form method="post" class="form-crud">
                                            <p id="heading-crud">Listagem</p>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nome</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $sql = "SELECT * FROM genres ORDER BY id ASC";
                                                    $resultado = $conn->query($sql);
                                                    if ($resultado->num_rows > 0) {
                                                        while ($row = $resultado->fetch_assoc()) {
                                                            echo "<tr>
                                                            <td>{$row['id']}</td>
                                                            <td>{$row['name']}</td>
                                                            </tr>
                                                            ";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4' class='text-center'>Nenhum produto cadastrado</td>
                                                        </tr>
                                                        </tbody>
                                                            </table>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <?php if (isset($_SESSION['erro'])): ?>
                                                <div class="text-danger text-center mt-3">
                                                    <?= $_SESSION['erro'];
                                                    unset($_SESSION['erro']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </form>
                                    </details>

                                    <details class="sub" id="sub-plat-list">
                                        <summary>Listar Plataformas</summary>
                                        <form method="post" class="form-crud">
                                            <p id="heading-crud">Listagem</p>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nome</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $sql = "SELECT * FROM platforms ORDER BY id ASC";
                                                    $resultado = $conn->query($sql);
                                                    if ($resultado->num_rows > 0) {
                                                        while ($row = $resultado->fetch_assoc()) {
                                                            echo "<tr>
                                                            <td>{$row['id']}</td>
                                                            <td>{$row['name']}</td>
                                                            </tr>
                                                            ";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4' class='text-center'>Nenhum produto cadastrado</td>
                                                        </tr>
                                                        </tbody>
                                                            </table>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <?php if (isset($_SESSION['erro'])): ?>
                                                <div class="text-danger text-center mt-3">
                                                    <?= $_SESSION['erro'];
                                                    unset($_SESSION['erro']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </form>
                                    </details>

                                    <details class="sub" id="sub-pub-list">
                                        <summary>Listar Publishers</summary>
                                        <form method="post" class="form-crud">
                                            <p id="heading-crud">Listagem</p>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nome</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $sql = "SELECT * FROM publishers ORDER BY id ASC";
                                                    $resultado = $conn->query($sql);
                                                    if ($resultado->num_rows > 0) {
                                                        while ($row = $resultado->fetch_assoc()) {
                                                            echo "<tr>
                                                            <td>{$row['id']}</td>
                                                            <td>{$row['name']}</td>
                                                            </tr>
                                                            ";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4' class='text-center'>Nenhum produto cadastrado</td>
                                                        </tr>
                                                        </tbody>
                                                            </table>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <?php if (isset($_SESSION['erro'])): ?>
                                                <div class="text-danger text-center mt-3">
                                                    <?= $_SESSION['erro'];
                                                    unset($_SESSION['erro']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </form>
                                    </details>

                                    <details class="sub" id="sub-dev-list">
                                        <summary>Listar Desenvolvedores</summary>
                                        <form method="post" class="form-crud">
                                            <p id="heading-crud">Listagem</p>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nome</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $sql = "SELECT * FROM developers ORDER BY id ASC";
                                                    $resultado = $conn->query($sql);
                                                    if ($resultado->num_rows > 0) {
                                                        while ($row = $resultado->fetch_assoc()) {
                                                            echo "<tr>
                                                            <td>{$row['id']}</td>
                                                            <td>{$row['name']}</td>
                                                            </tr>
                                                            ";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4' class='text-center'>Nenhum produto cadastrado</td>
                                                        </tr>
                                                        </tbody>
                                                            </table>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <?php if (isset($_SESSION['erro'])): ?>
                                                <div class="text-danger text-center mt-3">
                                                    <?= $_SESSION['erro'];
                                                    unset($_SESSION['erro']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </form>
                                    </details>

                                </div>
                                </details>

                                <details>
                                    <summary>🧙‍♂️ Usuários</summary>
                                    <div class="content">

                                        <details class="sub" id="sub-user-add">
                                            <summary>Cadastrar Usuários</summary>
                                            <form method="post" class="form-crud" action="../process/create_acount_admin.php">
                                                <p id="heading-crud">Cadastro</p>
                                                <div class="field-crud">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                        viewBox="0 0 19 19" height="16" width="16"
                                                        class="input-icon-crud">
                                                        <path
                                                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                                    </svg>
                                                    <input type="text" class="input-field-crud" name="nome"
                                                        placeholder="Nome de Usuário" autocomplete="on" required />
                                                </div>
                                                <div class="field">
                                                    <svg viewBox="0 0 16 16" fill="currentColor" height="16" width="16"
                                                        xmlns="http://www.w3.org/2000/svg" class="input-icon-crud">
                                                        <path
                                                            d="M13.106 7.222c0-2.967-2.249-5.032-5.482-5.032-3.35 0-5.646 2.318-5.646 5.702 0 3.493 2.235 5.708 5.762 5.708.862 0 1.689-.123 2.304-.335v-.862c-.43.199-1.354.328-2.29.328-2.926 0-4.813-1.88-4.813-4.798 0-2.844 1.921-4.881 4.594-4.881 2.735 0 4.608 1.688 4.608 4.156 0 1.682-.554 2.769-1.416 2.769-.492 0-.772-.28-.772-.76V5.206H8.923v.834h-.11c-.266-.595-.881-.964-1.6-.964-1.4 0-2.378 1.162-2.378 2.823 0 1.737.957 2.906 2.379 2.906.8 0 1.415-.39 1.709-1.087h.11c.081.67.703 1.148 1.503 1.148 1.572 0 2.57-1.415 2.57-3.643zm-7.177.704c0-1.197.54-1.907 1.456-1.907.93 0 1.524.738 1.524 1.907S8.308 9.84 7.371 9.84c-.895 0-1.442-.725-1.442-1.914z">
                                                        </path>
                                                    </svg>
                                                    <input type="text" class="input-field-crud" name="email"
                                                        placeholder="E-mail" autocomplete="on" required />
                                                </div>
                                                <div class="field-crud">
                                                    <svg viewBox="0 0 16 16" fill="currentColor" height="16" width="16"
                                                        xmlns="http://www.w3.org/2000/svg" class="input-icon-crud">
                                                        <path
                                                            d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z">
                                                        </path>
                                                    </svg>
                                                    <input type="password" class="input-field-crud" name="senha"
                                                        placeholder="Senha" required />
                                                </div>
                                                <div class="select">
                                                    <!-- From Uiverse.io by gharsh11032000 -->
                                                    <div class="radio-button-container">
                                                        <div class="radio-button">
                                                            <input type="radio" class="radio-button__input" id="radio1"
                                                                name="nivel" value="user">
                                                            <label class="radio-button__label" for="radio1">
                                                                <span class="radio-button__custom"></span>
                                                                user
                                                            </label>
                                                        </div>
                                                        <div class="radio-button">
                                                            <input type="radio" class="radio-button__input" id="radio2"
                                                                name="nivel" value="admin">
                                                            <label class="radio-button__label" for="radio2">
                                                                <span class="radio-button__custom"></span>
                                                                admin
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="submit" class="button2-crud">Cadastrar</button>
                                                <?php if (isset($_SESSION['erro'])): ?>
                                                    <div class="text-danger text-center mt-3">
                                                        <?= $_SESSION['erro'];
                                                        unset($_SESSION['erro']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </form>
                                        </details>

                                        <details class="sub" id="sub-user-list">
                                            <summary>Listar Usuarios</summary>
                                            <form method="post" class="form-crud">
                                                <p id="heading-crud">Listagem</p>
                                                <table>
                                                    <thead>
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>Nome</th>
                                                            <th>Email</th>
                                                            <th>Nivel</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php
                                                        $sql = "SELECT * FROM users ORDER BY id ASC";
                                                        $resultado = $conn->query($sql);
                                                        if ($resultado->num_rows > 0) {
                                                            while ($row = $resultado->fetch_assoc()) {
                                                                echo "<tr>
                                                            <td>{$row['id']}</td>
                                                            <td>{$row['name']}</td>
                                                            <td>{$row['email']}</td>
                                                            <td>{$row['access_level']}</td>
                                                            </tr>
                                                            ";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='4' class='text-center'>Nenhum produto cadastrado</td>
                                                        </tr>
                                                        </tbody>
                                                            </table>";
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                                <?php if (isset($_SESSION['erro'])): ?>
                                                    <div class="text-danger text-center mt-3">
                                                        <?= $_SESSION['erro'];
                                                        unset($_SESSION['erro']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </form>
                                        </details>

                                    </div>
                                </details>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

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
        document.querySelectorAll('.accordion > details > summary').forEach(summary => {
            summary.addEventListener('click', function () {
                const parent = this.parentElement;
                const all = document.querySelectorAll('.accordion > details');

                all.forEach(d => {
                    if (d !== parent) d.removeAttribute('open');
                });
            });
        });

        document.querySelectorAll('.accordion .sub > summary').forEach(summary => {
            summary.addEventListener('click', function () {
                const parent = this.parentElement;  // <details> do sub
                const siblings = parent.parentElement.querySelectorAll('.sub');

                siblings.forEach(sub => {
                    if (sub !== parent) sub.removeAttribute('open');
                });
            });
        });
    </script>

    <!-- Scripts -->
    <script src="../assets/js/autocomplete.js"></script>
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/isotope.min.js"></script>
    <script src="../assets/js/owl-carousel.js"></script>
    <script src="../assets/js/tabs.js"></script>
    <script src="../assets/js/popup.js"></script>
    <script src="../assets/js/custom.js"></script>
    <script src="../assets/js/script.js"></script>

</body>

</html>