<?php
session_start();
include_once 'config.php';

if ($_POST) {
    $email = mysqli_real_escape_string($conexao, $_POST['email_usuario']);
    $senha = $_POST['senha'];

    $query = "SELECT id_usuario, nome_usuario, email_usuario, senha, admin 
              FROM usuarios 
              WHERE email_usuario = '$email'";

    $resultado = mysqli_query($conexao, $query);

    if (mysqli_num_rows($resultado) == 1) {
        $usuario = mysqli_fetch_assoc($resultado);

        if (password_verify($senha, $usuario['senha'])) {
            // ✅ Cria sessão do usuário logado
            $_SESSION['id_usuario']   = (int)$usuario['id_usuario'];
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
            $_SESSION['admin']        = (int)$usuario['admin'];

            // ✅ Define mensagem flash de sucesso
            $_SESSION['flash'] = [
                'tipo' => 'sucesso',
                'mensagem' => 'Login realizado com sucesso!'
            ];

            // ✅ Redireciona conforme o perfil
            if ($_SESSION['admin'] === 1) {
                header('Location: administrador.php');
                exit();
            } else {
                header('Location: index.php');
                exit();
            }

        } else {
            // ❌ Senha incorreta
            $_SESSION['msg'] = "❌ Senha incorreta! Tente novamente.";
            $_SESSION['msg_tipo'] = "erro";
            header('Location: form_login.php');
            exit();
        }
    } else {
        // ❌ Usuário não encontrado
        $_SESSION['msg'] = "❌ Usuário não encontrado! Você deve se cadastrar primeiro.";
        $_SESSION['msg_tipo'] = "erro";
        header('Location: form_login.php');
        exit();
    }
}
?>
