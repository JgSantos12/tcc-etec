<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Criar Categorias</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
        </div>

        <ul class="cabecalho_menu">
            <li><a href="administrador.php" class="cabecalho_menu_link">Administrador</a></li>

            <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>

            <li><a href="perfil.php" class="cabecalho_menu_link perfil">Meu Perfil</a></li>
        </ul>
    </header>

    <main class="cadastro_main">
        <div class="campanhas_card">
            <h1 class="cadastro_titulo">Criar Categorias</h1>
            <p class="cadastro_descricao">Crie categorias que organizarão seus produtos.</p>

            <!-- Mensagem vinda via GET -->
            <?php if (isset($_GET['mensagem'])): ?>
                <p class="mensagem erro"><?php echo htmlspecialchars($_GET['mensagem']); ?></p>
            <?php endif; ?>

            <form action="categorias.php" method="POST">
                <div class="form_grupo">
                    <label for="nome_categoria" class="form_label">Nome da Categoria:</label><br>
                    <input type="text" id="nome_categoria" name="nome_categoria" required class="form_input">
                </div>

                <button type="submit" class="form_botao">Criar Categoria</button>
            </form>
        </div>
    </main>

</body>

</html>