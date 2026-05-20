<?php
include_once "config.php";
session_start();

// Só admins podem criar campanhas
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo_campanha = $_POST['titulo_campanha'];
    $descricao = $_POST['descricao'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];

    // Upload da imagem (opcional)
    $imagem = null;
    if (!empty($_FILES['imagem']['name'])) {
        $nomeArquivo = uniqid() . "_" . basename($_FILES['imagem']['name']);
        $caminho = "uploads/" . $nomeArquivo;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
            $imagem = $caminho;
        }
    }

    $sql = "INSERT INTO campanhas (titulo_campanha, descricao, data_inicio, data_fim, imagem) 
            VALUES ('$titulo_campanha', '$descricao', '$data_inicio', '$data_fim', '$imagem')";

    if (mysqli_query($conexao, $sql)) {
        $_SESSION['msg_campanha'] = "Campanha criada com sucesso!";
        header("Location: administrador.php"); 
        exit;
    } else {
        $_SESSION['msg_campanha'] = "Erro ao criar campanha: " . mysqli_error($conexao);
        header("Location: administrador.php");
        exit;
    }
}
?>
