<?php
include_once "config.php";
include_once "verificar_sessao.php";

// Busca as informações do usuário logado
$sql = "SELECT nome_usuario, email_usuario, telefone_usuario, endereco_usuario FROM usuarios WHERE id_usuario = $id_usuario";
$result = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Editar Perfil</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <a href="index.php">
                <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
            </a>
        </div>

        <ul class="cabecalho_menu">
            <li><a href="index.php" class="cabecalho_menu_link">Início</a></li>

            <?php if ($usuario_logado == "usuario" || $usuario_logado == "visitante"): ?>
                <li><a href="lista_campanhas.php" class="cabecalho_menu_link">Campanhas</a></li>
            <?php endif; ?>

            <?php if ($usuario_logado == "admin"): ?>
                <li><a href="administrador.php" class="cabecalho_menu_link">Administrador</a></li>
            <?php endif; ?>

            <?php if ($usuario_logado == "usuario"): ?>
                <li><a href="#" class="cabecalho_menu_link">Minhas Doações</a></li>
            <?php endif; ?>

            <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>

            <?php if ($usuario_logado == "usuario" || $usuario_logado == "admin"): ?>
                <li><a href="perfil.php" class="cabecalho_menu_link perfil">Meu Perfil</a></li>
            <?php else: ?>
                <li><a href="form_cadastro.php" class="cabecalho_menu_link perfil">Cadastre-se</a></li>
            <?php endif; ?>

        </ul>
        </header>
        <main class="cadastro_main">
            <div class="cadastro_card">
                <h1 class="cadastro_titulo">Editar Perfil</h1>

                <form action="atualizar_perfil.php" method="POST">
                    <div class="form_grupo">
                        <label for="nome_usuario" class="form_label">Nome:</label>
                        <input type="text" name="nome_usuario" id="nome_usuario" class="form_input"
                            value="<?php echo htmlspecialchars($usuario['nome_usuario']); ?>" required>
                    </div>

                    <div class="form_grupo">
                        <label for="email_usuario" class="form_label">E-mail:</label>
                        <input type="email" name="email_usuario" id="email_usuario" class="form_input"
                            value="<?php echo htmlspecialchars($usuario['email_usuario']); ?>" required>
                    </div>

                    <div class="form_grupo">
                        <label for="telefone_usuario" class="form_label">Telefone:</label>
                        <input type="text" name="telefone_usuario" id="telefone_usuario" class="form_input"
                            value="<?php echo htmlspecialchars($usuario['telefone_usuario']); ?>" maxlength="15">
                    </div>

                    <div class="form_grupo">
                        <label for="endereco_usuario" class="form_label">Endereço:</label>
                        <textarea name="endereco_usuario" id="endereco_usuario" class="form_textarea"
                            rows="3"><?php echo htmlspecialchars($usuario['endereco_usuario']); ?></textarea>
                    </div>

                    <hr>

                    <h3 class="form_subtitulo">Alterar senha (opcional)</h3>
                    <div class="form_grupo">
                        <label for="nova_senha" class="form_label">Nova senha:</label>
                        <input type="password" name="nova_senha" id="nova_senha" class="form_input" minlength="6">
                    </div>

                    <div class="form_grupo">
                        <label for="confirmar_senha" class="form_label">Confirmar nova senha:</label>
                        <input type="password" name="confirmar_senha" id="confirmar_senha" class="form_input"
                            minlength="6">
                    </div>

                    <hr>

                    <div class="form_grupo">
                        <label for="senha_atual" class="form_label">Confirme sua senha atual:</label>
                        <input type="password" name="senha_atual" id="senha_atual" class="form_input" required>
                    </div>
                    <div class="form_acoes">
                        <button type="submit" class="form_botao">Salvar Alterações</button>
                        <button type="button" class="form_botao2"
                            onclick="window.location='perfil.php'">Cancelar</button>
                    </div>
                </form>
            </div>
        </main>
</body>

</html>