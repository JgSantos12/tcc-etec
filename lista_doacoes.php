<?php
include_once "config.php";
include_once "verificar_sessao.php";

// Filtragem admin
$nome_usuario_filtro = isset($_GET['nome_usuario']) ? mysqli_real_escape_string($conexao, $_GET['nome_usuario']) : '';
$pendentes_filtro = isset($_GET['pendentes']) ? true : false;

// Atualização inline do status (para admin)
if ($_SERVER["REQUEST_METHOD"] == "POST" && $usuario_logado == "admin") {
    $id_doacao = intval($_POST['id_doacao']);
    $novo_status = mysqli_real_escape_string($conexao, $_POST['novo_status']);
    mysqli_query($conexao, "UPDATE doacoes SET status_doacao = '$novo_status' WHERE id_doacao = $id_doacao");
    header("Location: lista_doacoes.php");
    exit;
}

$condicao = "";
$tituloPagina = "";

// Usuário comum — Minhas doações
if ($usuario_logado == "usuario") {
    $condicao = "WHERE d.id_usuario = $id_usuario";
    $tituloPagina = "Minhas Doações";

    // Admin — Doação específica
} elseif ($usuario_logado == "admin" && isset($_GET['id_doacao'])) {
    $id_doacao = intval($_GET['id_doacao']);
    $condicao = "WHERE d.id_doacao = $id_doacao";
    $tituloPagina = "Detalhes da Doação";

    // Admin — Doações de uma campanha específica
} elseif ($usuario_logado == "admin" && isset($_GET['id_campanha'])) {
    $id_campanha = intval($_GET['id_campanha']);
    $condicao = "WHERE d.id_campanha = $id_campanha";
    $tituloPagina = "Doações da Campanha";

   
} elseif ($usuario_logado == "admin" && isset($_GET['id_usuario'])) {
    $id_usuario = intval($_GET['id_usuario']);
    $result_nome = mysqli_query($conexao, "SELECT nome_usuario FROM usuarios WHERE id_usuario = $id_usuario");
    $nome_usuario = mysqli_fetch_assoc($result_nome)['nome_usuario'] ?? '';
    $condicao = "WHERE d.id_usuario = $id_usuario";
    $tituloPagina = "Doações de " . htmlspecialchars($nome_usuario);
    // Admin — Todas as doações
} elseif ($usuario_logado == "admin") {
    $condicao = "WHERE 1=1"; // base para filtros admin
    $tituloPagina = "Todas as Doações";

    if (!empty($nome_usuario_filtro)) {
        $condicao .= " AND u.nome_usuario LIKE '%$nome_usuario_filtro%'";
    }
    if ($pendentes_filtro) {
        $condicao .= " AND d.status_doacao = 'pendente'";
    }
}

// 🔍 Consulta principal
$sql = "
SELECT 
    d.id_doacao,
    d.data_doacao,
    d.forma_entrega,
    d.status_doacao,
    cam.titulo_campanha,
    u.nome_usuario,
    u.endereco_usuario,
    COUNT(i.id_produto) AS qtd_produtos
FROM doacoes d
INNER JOIN itens_doacao i ON d.id_doacao = i.id_doacao
LEFT JOIN campanhas cam ON d.id_campanha = cam.id_campanha
LEFT JOIN usuarios u ON d.id_usuario = u.id_usuario
$condicao
GROUP BY d.id_doacao
ORDER BY d.data_doacao DESC
";

$result = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bazar Tenrikyo - <?php echo $tituloPagina; ?></title>
    <link rel="stylesheet" href="styles.css" />
</head>

<body>
    <?php
    if (isset($_SESSION['flash'])) {
        $msg = addslashes($_SESSION['flash']['mensagem']);
        unset($_SESSION['flash']); // remove para não repetir
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('$msg');
        });
    </script>";
    }
    ?>

    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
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

        <!-- Formulário de filtro admin -->
        <?php if ($usuario_logado == "admin" && !isset($_GET['id_doacao']) && !isset($_GET['id_campanha'])): ?>
            <div class="filtros_secao">
                <form method="GET" class="filtro-doacoes">
                    <div class="filtro_pesquisa">
                        <img src="pesquisa.png" class="search-icon">
                        <input type="text" name="nome_usuario" placeholder="Pesquisar por usuário"
                            value="<?php echo htmlspecialchars($nome_usuario_filtro); ?>" class="pesquisa_pesquisa">
                    </div>
                    <div class="filtros_opcoes">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="pendentes" <?php echo $pendentes_filtro ? 'checked' : ''; ?>>
                            <span class="checkbox-label">Mostrar apenas pendentes</span>

                        </label>
                        <button type="submit" class="filtro_botao">Filtrar</button>
                        <?php if (!empty($nome_usuario_filtro) || $pendentes_filtro): ?>
                            <a href="lista_doacoes.php" class="limpar_link">Limpar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <div class="card-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                    $status = isset($row['status_doacao']) ? $row['status_doacao'] : '';
                    $classeBadge = "badge";
                    if ($status === "pendente") {
                        $classeBadge .= " badge-pendente";
                    } elseif ($status === "recebida") {
                        $classeBadge .= " badge-recebida";
                    } elseif ($status === "cancelada") {
                        $classeBadge .= " badge-cancelada";
                    }
                    ?>
                    <div class="card">
                        <div class="card-content">
                            <img src="donations.png" alt="Imagem de Doação" class="card_icon" />
                            <h3 class="card_titulo roxo"><?php echo htmlspecialchars($row['titulo_campanha']); ?></h3>

                            <?php if ($usuario_logado == "admin"): ?>
                                <div class="card_dados-div">
                                    <div class="card_dados-grupo"><strong>Usuário:</strong>
                                        <p><?php echo htmlspecialchars($row['nome_usuario']); ?></p>
                                    </div>
                                    <div class="card_dados-grupo"><strong>Data:</strong>
                                        <p><?php echo date("d/m/Y", strtotime($row['data_doacao'])); ?></p>
                                    </div>
                                </div>
                                <div class="card_dados-grupo2"><strong>Endereço:</strong>
                                    <p><?php echo htmlspecialchars($row['endereco_usuario']); ?></p>
                                </div>
                                <div class="card_dados-div">
                                    <div class="card_dados-grupo"><strong>Entrega:</strong>
                                        <p><?php echo ucfirst($row['forma_entrega']); ?></p>
                                    </div>
                                    <div class="card_dados-grupo"><strong>Produtos:</strong>
                                        <p><?php echo $row['qtd_produtos']; ?></p>
                                    </div>
                                </div>
                                <div class="card_status"><strong>Status:</strong>
                                    <p><span class="<?php echo $classeBadge; ?>"><?php echo ucfirst($status); ?></span></p>
                                </div>

                                <div class="card_botoes">
                                    <a href="lista_produtos.php?id_doacao=<?php echo $row['id_doacao']; ?>"
                                        class="card_botao fundo_roxo">Ver Produtos da Doação</a>
                                    <button type="button" class="editarStatusBtn card_botao fundo_azul">Editar Status</button>
                                </div>

                                <form method="POST" class="form-editar-status" style="display:none;">
                                    <input type="hidden" name="id_doacao" value="<?php echo $row['id_doacao']; ?>">
                                    <div class="form_status">
                                        <label for="novo_status" class="form_label">Novo status:</label>
                                        <select name="novo_status" required class="form_select">
                                            <option value="pendente" <?php if ($status == 'pendente')
                                                echo 'selected'; ?>>Pendente
                                            </option>
                                            <option value="recebida" <?php if ($status == 'recebida')
                                                echo 'selected'; ?>>Recebida
                                            </option>
                                        </select>
                                        <a href="cancelar_doacao.php?id=<?php echo $row['id_doacao']; ?>"
                                            class="card_botao fundo_vermelho"
                                            onclick="return confirm('Deseja cancelar toda esta doação?');">Cancelar doação</a>
                                        <button type="submit" class="form_botao">Salvar</button>
                                    </div>
                                </form>

                            <?php else: ?>
                                <div class="card_dados-div">
                                    <div class="card_dados-grupo"><strong>Data:</strong>
                                        <p><?php echo date("d/m/Y", strtotime($row['data_doacao'])); ?></p>
                                    </div>
                                    <div class="card_dados-grupo"><strong>Entrega:</strong>
                                        <p><?php echo ucfirst($row['forma_entrega']); ?></p>
                                    </div>
                                    <div class="card_dados-grupo"><strong>Produtos:</strong>
                                        <p><?php echo $row['qtd_produtos']; ?></p>
                                    </div>
                                    <div class="card_dados-grupo"><strong>Status:</strong>
                                        <p><span class="<?php echo $classeBadge; ?>"><?php echo ucfirst($status); ?></span></p>
                                    </div>
                                </div>
                                <div class="card_botoes">
                                    <a href="lista_produtos.php?id_doacao=<?php echo $row['id_doacao']; ?>"
                                        class="card_botao fundo_roxo">Ver Produtos</a>
                                    <?php if ($status == "pendente"): ?>
                                        <a href="cancelar_doacao.php?id=<?php echo $row['id_doacao']; ?>"
                                            class="card_botao fundo_vermelho"
                                            onclick="return confirm('Deseja cancelar toda esta doação?');">Cancelar doação</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="doacao_sem-doacao">
                <p>Não há doações registradas.<br></p>
                <?php if ($usuario_logado == "usuario"): ?>
                    <a href="lista_campanhas.php" class="card_botao fundo_azul">Clique aqui para doar</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const botoes = document.querySelectorAll(".editarStatusBtn");
            botoes.forEach(botao => {
                botao.addEventListener("click", function () {
                    const form = this.parentElement.nextElementSibling;
                    form.style.display = form.style.display === "none" ? "block" : "none";
                });
            });
        });
    </script>

</body>

</html>