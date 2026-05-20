<?php
include_once "config.php";
include_once "verificar_sessao.php";

$id_usuario = $_SESSION['id_usuario'];
$usuario_e_admin = ($usuario_logado == "admin");

// 🔹 Parâmetros possíveis
$id_doacao = isset($_GET['id_doacao']) ? intval($_GET['id_doacao']) : 0;
$id_campanha = isset($_GET['id_campanha']) ? intval($_GET['id_campanha']) : 0;
$categoria_filtro = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;

// 🔍 Montagem da query dinâmica
$tituloPagina = "Produtos";

// 🟢 Buscar categorias para filtro
$categorias_result = mysqli_query($conexao, "SELECT id_categoria, nome_categoria FROM categorias ORDER BY nome_categoria ASC");

if ($usuario_e_admin) {
    $condicao = "";
    if ($id_doacao > 0) {
        $condicao = "i.id_doacao = $id_doacao";
        $tituloPagina = "Produtos da Doação #$id_doacao";
    } elseif ($id_campanha > 0) {
        $condicao = "d.id_campanha = $id_campanha";
        $tituloPagina = "Produtos da Campanha #$id_campanha";
    } else {
        $condicao = "1=1";
        $tituloPagina = "Todos os Produtos";
    }

    if ($categoria_filtro > 0) {
        $condicao .= " AND p.id_categoria = $categoria_filtro";
    }

    $sql = "
        SELECT 
            p.id_produto,
            c.nome_categoria,
            p.descricao,
            p.tamanho,
            p.sexo
        FROM produtos p
        INNER JOIN categorias c ON p.id_categoria = c.id_categoria
        LEFT JOIN itens_doacao i ON p.id_produto = i.id_produto
        LEFT JOIN doacoes d ON i.id_doacao = d.id_doacao
        WHERE $condicao
        ORDER BY p.id_produto DESC
    ";

} else {
    if ($id_doacao <= 0) {
        die("Doação não informada.");
    }
    $sql = "
        SELECT 
            p.id_produto,
            c.nome_categoria,
            p.descricao,
            p.tamanho,
            p.sexo
        FROM produtos p
        INNER JOIN itens_doacao i ON p.id_produto = i.id_produto
        INNER JOIN categorias c ON p.id_categoria = c.id_categoria
        INNER JOIN doacoes d ON i.id_doacao = d.id_doacao
        WHERE i.id_doacao = $id_doacao AND d.id_usuario = $id_usuario
        ORDER BY p.id_produto DESC
    ";
    $tituloPagina = "Produtos da sua Doação";
}

$result = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - <?php echo $tituloPagina; ?></title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <img src="Bazar.png" alt="Ícone do Bazar" class="cabecalho_imagem">
        </div>
        <ul class="cabecalho_menu">
            <?php if ($usuario_logado == "usuario" || $usuario_logado == "visitante"): ?>
                <li><a href="index.php" class="cabecalho_menu_link">Início</a></li>
                <li><a href="lista_campanhas.php" class="cabecalho_menu_link">Campanhas</a></li>
            <?php endif; ?>
            <?php if ($usuario_logado == "admin"): ?>
                <li><a href="administrador.php" class="cabecalho_menu_link">Administrador</a></li>
            <?php endif; ?>
            <?php if ($usuario_logado == "usuario"): ?>
                <li><a href="lista_doacoes.php" class="cabecalho_menu_link">Minhas Doações</a></li>
            <?php endif; ?>
            <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>
            <?php if ($usuario_logado == "usuario" || $usuario_logado == "admin"): ?>
                <li><a href="perfil.php" class="cabecalho_menu_link perfil">Meu Perfil</a></li>
            <?php else: ?>
                <li><a href="form_cadastro.php" class="cabecalho_menu_link perfil">Cadastre-se</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <main class="lista_main">
        <h2 class="lista_titulo"><?php echo $tituloPagina; ?></h2>

        <?php if ($usuario_e_admin): ?>
            <div class="filtros_secao">
                <form method="GET" class="filtro-doacoes">
                    <div class="filtros_opcoes">
                        <?php if ($id_doacao > 0): ?>
                            <input type="hidden" name="id_doacao" value="<?php echo $id_doacao; ?>">
                        <?php elseif ($id_campanha > 0): ?>
                            <input type="hidden" name="id_campanha" value="<?php echo $id_campanha; ?>">
                        <?php endif; ?>
                        <select name="categoria" class="form_select">
                            <option value="0">Todas as categorias</option>
                            <?php while ($cat = mysqli_fetch_assoc($categorias_result)): ?>
                                <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($categoria_filtro == $cat['id_categoria']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nome_categoria']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="filtro_botao">Filtrar</button>
                    <?php if ($categoria_filtro > 0): ?>
                        <a
                            href="lista_produtos.php<?php echo ($id_doacao > 0 ? '?id_doacao=' . $id_doacao : ($id_campanha > 0 ? '?id_campanha=' . $id_campanha : '')); ?>" class="limpar_link">Limpar</a>
                    <?php endif; ?>
                </form>
            </div>
        <?php endif; ?>

        <div class="card-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <div class="card-content">
                            <img src="roupas.png" alt="Produto" class="card_icon" />
                            <h3 class="card_titulo roxo"><?php echo htmlspecialchars($row['nome_categoria']); ?></h3>
                            <p class="card_descricao2"><?php echo htmlspecialchars($row['descricao']); ?></p>
                            <div class="card_dados-div">
                                <div class="card_dados-grupo"><strong>Tamanho:</strong>
                                    <p><?php echo htmlspecialchars($row['tamanho']); ?></p>
                                </div>
                                <div class="card_dados-grupo"><strong>Sexo:</strong>
                                    <p><?php echo ucfirst($row['sexo']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="doacao_sem-doacao">
                    <p>Nenhum produto encontrado.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>