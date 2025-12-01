<?php
require_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $sql = "SELECT * FROM games WHERE id = '$id';";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['active'] == true) {
            $sql2 = "UPDATE games SET active = false WHERE id = '$id'";
            if ($conn->query($sql2)) {
                header("Location: ../pages/dashboard.php#sub-game-del");
            } else {
                echo "Erro ao desativar" . $conn->error;
            }
        } else {
            $sql3 = "UPDATE games SET active = true WHERE id = '$id'";
            if ($conn->query($sql3)) {
                header("Location: ../pages/dashboard.php#sub-game-del");
            } else {
                echo "Erro ao ativar" . $conn->error;
            }
        }
    }
}
?>