<?php
include_once "config.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_categoria = trim($_POST['nome_categoria']);

    if (!empty($nome_categoria)) {
        $sql_check = "SELECT * FROM categorias WHERE LOWER(nome_categoria) = LOWER('$nome_categoria')";
        $result_check = mysqli_query($conexao, $sql_check);

        if (mysqli_num_rows($result_check) > 0) {
            $_SESSION['flash'] = ['mensagem' => "⚠️ Já existe uma categoria com esse nome."];
            header("Location: form_categoria.php");
            exit();
        } else {
            $sql = "INSERT INTO categorias (nome_categoria) VALUES ('$nome_categoria')";
            if (mysqli_query($conexao, $sql)) {
                $_SESSION['flash'] = ['mensagem' => "✅ Categoria criada com sucesso!"];
                header("Location: administrador.php"); // redireciona e mostra o popup
                exit();
            } else {
                $_SESSION['flash'] = ['mensagem' => "❌ Erro ao criar categoria: " . mysqli_error($conexao)];
                header("Location: form_categoria.php");
                exit();
            }
        }
    } else {
        $_SESSION['flash'] = ['mensagem' => "⚠️ O nome da categoria não pode estar vazio."];
        header("Location: form_categoria.php");
        exit();
    }
}
