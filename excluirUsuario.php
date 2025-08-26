<?php
require 'util.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM usuario WHERE cod_usuario = ?");
$stmt->execute([$id]);

header("Location: usuarios.php");
?>
