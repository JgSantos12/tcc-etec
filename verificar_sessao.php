<?php
session_start();
include_once 'config.php';

// valores padrão (para quem não está logado)
$usuario_logado = "visitante"; 
$nome_usuario   = "";
$id_usuario     = 0;
$admin          = 0;

// Verifica se está logado
if (isset($_SESSION['id_usuario'])) {
    $id_usuario   = $_SESSION['id_usuario'];
    $nome_usuario = $_SESSION['nome_usuario'];
    $admin        = $_SESSION['admin']; 

    if ($admin == 1) {
        $usuario_logado = "admin";
    } else {
        $usuario_logado = "usuario";
    }
}
?>

