<?php
session_start();
include_once 'config.php';

if ($_POST) {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome_usuario']);
    $email = mysqli_real_escape_string($conexao, $_POST['email_usuario']);
    $telefone = mysqli_real_escape_string($conexao, $_POST['telefone_usuario']);
    $endereco = mysqli_real_escape_string($conexao, $_POST['endereco_usuario']);
    
    // HASH da senha
    $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    
    // Verificar se email já existe
    $check_email = "SELECT id_usuario FROM usuarios WHERE email_usuario = '$email'";
    $resultado = mysqli_query($conexao, $check_email);
    
    if (mysqli_num_rows($resultado) > 0) {
        $_SESSION['msg'] = "❌ Este e-mail já está cadastrado. Tente outro.";
        $_SESSION['msg_tipo'] = "erro";
        header('Location: form_cadastro.php');
        exit();
    } else {
        $query = "INSERT INTO usuarios (nome_usuario, email_usuario, telefone_usuario, endereco_usuario, senha, admin) 
                  VALUES ('$nome', '$email', '$telefone', '$endereco', '$senha_hash', 0)";
        
        if (mysqli_query($conexao, $query)) {
            $_SESSION['msg'] = "✅ Cadastro realizado com sucesso! Agora faça login.";
            $_SESSION['msg_tipo'] = "sucesso";
            header('Location: form_login.php');
            exit();
        } else {
            $_SESSION['msg'] = "❌ Erro ao cadastrar. Tente novamente.";
            $_SESSION['msg_tipo'] = "erro";
            header('Location: form_cadastro.php');
            exit();
        }
    }
}
?>