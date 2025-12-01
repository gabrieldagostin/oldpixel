<?php
session_start();
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);
    if (isset($_SESSION['logado']) && $_SESSION['access_level'] == 'admin') {
        $nivel_acesso = $_POST['nivel'];
    } else {
        $nivel_acesso = "user";
    }

    $sql = "INSERT INTO users(name, email, password, access_level) VALUES ('$nome', '$email', '$senha', '$nivel_acesso');";
    if ($conn->query($sql)) {
        $msg = "Usuário cadastrado com sucesso!";
        $_SESSION['logado'] = true;
        $id = $conn -> insert_id;
        $sql2 = "SELECT * FROM users WHERE id = '$id'";
        $result = $conn -> query($sql2);
        if ($result -> num_rows > 0) {
            $row = $result -> fetch_assoc();
            $_SESSION['id'] = $row['id'];
            $_SESSION['nome'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['access_level'] = $row['access_level'];
        }
        if ($_SESSION['access_level'] == 'admin') {
            header('Location: ../pages/dashboard.php#sub-user-add');
        } else {
            header('Location: ../pages/profile.php');
        }
    } else {
        $msg = "Erro ao cadastrar:" . $conn->error;
    }
}

?>