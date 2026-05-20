<?php
include_once "config.php";
include_once "verificar_sessao.php";

// Verifica se a campanha foi informada
if (!isset($_GET['id'])) {
    die("Campanha não informada.");
}

$id_campanha = (int)$_GET['id'];

// Busca os dados da campanha
$sql = "SELECT * FROM campanhas WHERE id_campanha = $id_campanha";
$result = mysqli_query($conexao, $sql);
$campanha = mysqli_fetch_assoc($result);

if (!$campanha) {
    die("Campanha não encontrada.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Editar Campanha</title>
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
        <li><a href="administrador.php" class="cabecalho_menu_link">Administrador</a></li>
        <li><a href="lista_campanhas.php" class="cabecalho_menu_link">Campanhas</a></li>
        <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>
        <li><a href="perfil.php" class="cabecalho_menu_link perfil">Meu Perfil</a></li>
    </ul>
</header>

<main class="cadastro_main">
    <div class="cadastro_card">
        <h1 class="cadastro_titulo">Editar Campanha</h1>

        <form action="atualizar_campanha.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_campanha" value="<?php echo $campanha['id_campanha']; ?>">

            <div class="form_grupo">
                <label for="titulo_campanha" class="form_label">Título:</label>
                <input type="text" name="titulo_campanha" id="titulo_campanha" class="form_input"
                    value="<?php echo htmlspecialchars($campanha['titulo_campanha']); ?>" required>
            </div>

            <div class="form_grupo">
                <label for="descricao" class="form_label">Descrição:</label>
                <textarea name="descricao" id="descricao" class="form_textarea" rows="4"
                    required><?php echo htmlspecialchars($campanha['descricao']); ?></textarea>
            </div>

            <div class="form_grupo">
                <label for="data_inicio" class="form_label">Data de Início:</label>
                <input type="date" name="data_inicio" id="data_inicio" class="form_input"
                    value="<?php echo htmlspecialchars($campanha['data_inicio']); ?>" required>
            </div>

            <div class="form_grupo">
                <label for="data_fim" class="form_label">Data de Fim:</label>
                <input type="date" name="data_fim" id="data_fim" class="form_input"
                    value="<?php echo htmlspecialchars($campanha['data_fim']); ?>" required>
            </div>

            <div class="form_grupo">
                <label for="imagem" class="form_label">Imagem da Campanha:</label>
                <?php if (!empty($campanha['imagem'])): ?>
                    <img src="<?php echo $campanha['imagem']; ?>" alt="Imagem atual" width="150" style="display:block;margin-bottom:10px;border-radius:10px;">
                <?php endif; ?>
                <input type="file" name="imagem" id="imagem" class="form_input">
                <small>Deixe em branco para manter a imagem atual.</small>
            </div>

            <div class="form_acoes">
                <button type="submit" class="form_botao">Salvar Alterações</button>
                <button type="button" class="form_botao2" onclick="window.location='lista_campanhas.php'">Cancelar</button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
