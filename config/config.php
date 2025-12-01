<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "oldpixel_db";

$conn = new mysqli($server, $user, $password, $database);

if ($conn -> connect_error) {
    die("Falha de conexão: ".$conn -> connect_error);
}
?>