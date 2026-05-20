<?php
session_start();

// Guarda a mensagem antes de destruir a sessão
$mensagem = "Logout concluído! Obrigado por fazer parte do Bazar Tenrikyo.";

// Limpa e encerra a sessão atual
session_unset();
session_destroy();

// Inicia nova sessão só para armazenar a mensagem de pop-up
session_start();
$_SESSION['msg_logout'] = $mensagem;

// Redireciona para o index
header("Location: index.php");
exit;
?>
