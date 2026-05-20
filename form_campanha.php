<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Criar Campanhas</title>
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
            <h1 class="cadastro_titulo">Criar Campanhas</h1>
            <p class="cadastro_descricao">Crie campanhas que ficarão disponíveis à todos os usuários</p>

            <form action="campanha.php" method="POST" enctype="multipart/form-data">
                <div class="form_grupo">
                    <label for="titulo_campanha" class="form_label">Título:</label>
                    <input type="text" id="titulo_campanha" name="titulo_campanha" required class="form_input">
                </div>

                <div class="form_grupo">
                    <label for="descricao" class="form_label">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="4" required class="form_textarea"></textarea>
                </div>

                <div class="doacoes_grupo">
                    <div class="form_grupo">
                        <label for="data_inicio" class="form_label">Data de Início:</label>
                        <input type="date" id="data_inicio" name="data_inicio" required class="form_input form_data">
                    </div>

                    <div class="form_grupo">
                        <label for="data_fim" class="form_label">Data de Fim:</label>
                        <input type="date" id="data_fim" name="data_fim" required class="form_input form_data">
                    </div>
                </div>

                <div class="form_grupo">
                    <label for="imagem" class="form_label">Imagem da campanha:</label>
                    <input type="file" id="imagem" name="imagem" class="form_input">
                </div>

                <button type="submit" class="form_botao">Criar Campanha</button>
        </div>





        </form>
        </div>
    </main>

</body>

</html>