<?php
session_start();

require_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $oldpassword = ['oldpassword'];
    $newpassword = $_POST['password'];
    
    $sql1 = "SELECT * FROM users WHERE id = '{$_SESSION['id']}'";
    $result = $conn -> query($sql1);
    if ($result -> num_rows > 0) {
        $row = $result -> fetch_assoc();
    }

    if ($name == null) {
        $name = $row['name'];
    } else {
        $name = trim($name);
    }

    if ($email == null) {
        $email = $row['email'];
    } else {
        $email = trim($email);
    }

    if ($oldpassword == $row['password']) {
        if ($newpassword == null) {
            $newpassword = $row['password'];
        }
    } else {
        $newpassword = $row['password'];
    }

    $id = $_SESSION['id'];

    $sql2 = "UPDATE users 
        SET name = '$name', email = '$email', password = '$newpassword'
        WHERE id = '$id'";


    if ($conn->query($sql2)) {
        $_SESSION['nome'] = $name;
        header("Location: ../pages/profile.php");
    } else {
        die("Erro: " . $conn -> error);
    }
    exit;
}
?>