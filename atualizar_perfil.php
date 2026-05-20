<?php
include_once "config.php";
include_once "verificar_sessao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Escapa os dados para evitar problemas de SQL Injection
    $nome = mysqli_real_escape_string($conexao, trim($_POST["nome_usuario"] ?? ''));
    $email = mysqli_real_escape_string($conexao, trim($_POST["email_usuario"] ?? ''));
    $telefone = mysqli_real_escape_string($conexao, trim($_POST["telefone_usuario"] ?? ''));
    $endereco = mysqli_real_escape_string($conexao, trim($_POST["endereco_usuario"] ?? ''));
    $senha_atual = $_POST["senha_atual"] ?? '';
    $nova_senha = $_POST["nova_senha"] ?? '';
    $confirmar_senha = $_POST["confirmar_senha"] ?? '';

    // Verifica se o usuário existe
    $sql_check = "SELECT senha FROM usuarios WHERE id_usuario = $id_usuario";
    $result = mysqli_query($conexao, $sql_check);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo "<script>alert('Usuário não encontrado!'); window.history.back();</script>";
        exit;
    }

    $user = mysqli_fetch_assoc($result);

    // Verifica senha atual
    if (!password_verify($senha_atual, $user['senha'])) {
        echo "<script>alert('Senha atual incorreta!'); window.history.back();</script>";
        exit;
    }

    // Monta query de atualização
    if (!empty($nova_senha)) {
        if ($nova_senha !== $confirmar_senha) {
            echo "<script>alert('As novas senhas não coincidem!'); window.history.back();</script>";
            exit;
        }
        $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $sql_update = "
            UPDATE usuarios 
            SET nome_usuario = '$nome', 
                email_usuario = '$email', 
                telefone_usuario = '$telefone', 
                endereco_usuario = '$endereco', 
                senha = '$nova_senha_hash'
            WHERE id_usuario = $id_usuario
        ";
    } else {
        $sql_update = "
            UPDATE usuarios 
            SET nome_usuario = '$nome', 
                email_usuario = '$email', 
                telefone_usuario = '$telefone', 
                endereco_usuario = '$endereco'
            WHERE id_usuario = $id_usuario
        ";
    }

    // Executa a atualização
    if (mysqli_query($conexao, $sql_update)) {
        // Atualiza sessão com os novos valores
        $_SESSION['nome_usuario'] = $nome;
        $_SESSION['email_usuario'] = $email;
        $_SESSION['telefone_usuario'] = $telefone;
        $_SESSION['endereco_usuario'] = $endereco;

        echo "<script>alert('Perfil atualizado com sucesso!'); window.location='perfil.php';</script>";
        exit;
    } else {
        echo "<script>alert('Erro ao atualizar perfil.'); window.history.back();</script>";
        exit;
    }
}
?>
