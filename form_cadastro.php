<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Cadastro</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
        </div>

        <ul class="cabecalho_menu">
            <li><a href="index.php" class="cabecalho_menu_link">Início</a></li>
            <li><a href="lista_campanhas.php" class="cabecalho_menu_link">Campanhas</a></li>
            <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>
            <li><a href="form_login.php" class="cabecalho_menu_link perfil">Login</a></li>
        </ul>
    </header>
    <main class="cadastro_main">
        <div class="cadastro_card">
            <h1 class="cadastro_titulo">Criar Conta</h1>
            <p class="cadastro_descricao">Junte-se à corrente de solidariedade</p>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="mensagem <?= $_SESSION['msg_tipo'] ?>">
                    <?= $_SESSION['msg'] ?>
                </div>
                <?php unset($_SESSION['msg']);
                unset($_SESSION['msg_tipo']); ?>
            <?php endif; ?>

            <form action="cadastro.php" method="post">
                <div class="form_grupo">
                    <label for="nome_usuario" class="form_label">Nome Completo</label>
                    <input type="text" name="nome_usuario" id="nome_usuario" class="form_input" required maxlength="60">
                </div>
                <div class="form_grupo">
                    <label for="email_usuario" class="form_label">E-mail</label>
                    <input type="text" name="email_usuario" id="email_usuario" class="form_input" required
                        maxlength="100">
                </div>
                <div class="form_grupo">
                    <label for="telefone_usuario" class="form_label">Telefone</label>
                    <input type="tel" name="telefone_usuario" id="telefone_usuario" class="form_input" required
                        maxlength="14" placeholder="(00)00000-0000">
                </div>
                <div class="form_grupo">
                    <label for="endereco_usuario" class="form_label">Endereço</label>
                    <textarea name="endereco_usuario" id="endereco_usuario" class="form_textarea" required
                        maxlength="200" placeholder="Rua, número, cidade - CEP"></textarea>
                </div>
                <div class="form_grupo">
                    <label for="senha" class="form_label">Crie a sua senha</label>
                    <input type="password" name="senha" id="senha" class="form_input" required maxlength="255">
                </div>
                <button type="submit" class="form_botao">Criar Conta</button>
            </form>
            <p class="cadastro_link">
                Já tem uma conta? <a href="form_login.php">Faça login aqui</a>
            </p>
        </div>
    </main>
</body>

</html>