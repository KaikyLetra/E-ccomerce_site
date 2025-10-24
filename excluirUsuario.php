<?php
require 'util.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM usuario WHERE id_usuario = ?");
$stmt->execute([$id]);

header("Location: usuarios.php");
?>
