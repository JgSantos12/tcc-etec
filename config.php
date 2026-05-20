<?php
    $servidor="localhost";
    $usuario="root";
    $senha="";
    $bdname="bazar";


    $conexao = new mysqli($servidor, $usuario, $senha, $bdname);

    if ($conexao ->connect_error){
        die("Erro na conexão: " . $conexao->connect_error);
    }
?>