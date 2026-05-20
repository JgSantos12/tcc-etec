<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Login</title>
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
            <li><a href="form_cadastro.php" class="cabecalho_menu_link perfil">Cadastrar</a></li>
        </ul>
    </header>
    <main class="cadastro_main">
        <div class="cadastro_card">
            <h1 class="cadastro_titulo">Faça o seu Login</h1>
            <p class="cadastro_descricao">Junte-se à corrente de solidariedade</p>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="mensagem <?= $_SESSION['msg_tipo'] ?>">
                    <?= $_SESSION['msg'] ?>
                </div>
                <?php unset($_SESSION['msg']);
                unset($_SESSION['msg_tipo']); ?>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="form_grupo">
                    <label for="email_usuario" class="form_label">E-mail</label>
                    <input type="text" name="email_usuario" id="email_usuario" class="form_input" required
                        maxlength="100">
                </div>
                <div class="form_grupo">
                    <label for="senha" class="senha">Senha</label>
                    <input type="password" name="senha" id="senha" class="form_input" required maxlength="255">
                </div>
                <button type="submit" class="form_botao">Login</button>
            </form>
            <p class="cadastro_link">
                Não tem uma conta? <a href="form_cadastro.php">Cadastre-se aqui</a>
            </p>
        </div>
    </main>
</body>

<?php
if (isset($_GET['motivo']) && $_GET['motivo'] === 'doacao') {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('Para realizar uma doação é necessário estar logado.');
        });
    </script>";
}
?>

</html>