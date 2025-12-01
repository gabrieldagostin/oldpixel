<?php
session_start();
require_once '../config/config.php';
$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM users WHERE email = '$email' AND password = '$senha'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $_SESSION['logado'] = true;
    $_SESSION['id'] = $user['id'];
    $_SESSION['nome'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['access_level'] = $user['access_level'];

    if ($user['access_level'] == 'admin') {
        header("Location: ../pages/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
} else {
    $_SESSION['erro'] = " E-mail ou senha inválidos";
    header("Location: ../pages/login.php");
    exit;
}
?>