<?php
session_start();
include_once "config.php"; // conexão com o banco

// --- BLOCO DE CONSULTAS PARA O DASHBOARD ---

// 1️⃣ Total de usuários cadastrados
$totalUsuarios = mysqli_fetch_assoc(mysqli_query($conexao, "
    SELECT COUNT(*) AS total FROM usuarios
"))['total'];

// 2️⃣ Total de doações recebidas
$totalRecebidas = mysqli_fetch_assoc(mysqli_query($conexao, "
    SELECT COUNT(DISTINCT i.id_doacao) AS total 
    FROM doacoes d
    JOIN itens_doacao i ON d.id_doacao = i.id_doacao 
    WHERE d.status_doacao = 'recebida'
"))['total'];

// 3️⃣ Total de doações pendentes
$totalPendentes = mysqli_fetch_assoc(mysqli_query($conexao, "
    SELECT COUNT(DISTINCT i.id_doacao) AS total 
     FROM doacoes d
    JOIN itens_doacao i ON d.id_doacao = i.id_doacao 
    WHERE d.status_doacao = 'pendente'
"))['total'];

// 4️⃣ Três doações pendentes mais próximas (por data de criação ou prevista)
$doacoesProximas = mysqli_query($conexao, "
    SELECT d.id_doacao, d.data_doacao, u.nome_usuario, u.endereco_usuario, d.forma_entrega
    FROM doacoes d
    JOIN usuarios u ON d.id_usuario = u.id_usuario
    WHERE d.status_doacao = 'pendente' 
      AND d.data_doacao >= CURDATE()
    ORDER BY d.data_doacao ASC
    LIMIT 3
");

// 5️⃣ Total de campanhas ativas
$totalCampanhas = mysqli_fetch_assoc(mysqli_query($conexao, "
    SELECT COUNT(*) AS total 
    FROM campanhas 
    WHERE data_fim >= CURDATE()
"))['total'];

// 6️⃣ Total de doações registradas
$totalDoacoes = mysqli_fetch_assoc(mysqli_query($conexao, "
    SELECT COUNT(DISTINCT id_doacao) AS total FROM itens_doacao
"))['total'];

// 7️⃣ Total de produtos arrecadados (contando todos os produtos)
$totalProdutos = mysqli_fetch_assoc(mysqli_query($conexao, "
    SELECT COUNT(*) AS total FROM produtos
"))['total'];

// --- POP-UPs de mensagens (login, logout, criação etc) ---
if (isset($_SESSION['flash'])) {
    $msg = addslashes($_SESSION['flash']['mensagem']);
    unset($_SESSION['flash']); // remove após mostrar
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('$msg');
        });
    </script>";
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Painel do Administrador</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <aside class="menu-lateral">
        <h2 class="menu-lateral_titulo">Administrador</h2>
        <ul class="menu-lateral_lista">
            <li onclick="mostrarSecao('campanhas')" class="menu-lateral_opcao">Campanhas</li>
            <li onclick="mostrarSecao('doacoes')" class="menu-lateral_opcao">Doações</li>
            <li onclick="mostrarSecao('estatisticas')" class="menu-lateral_opcao ativo">Estatísticas</li>
            <li onclick="mostrarSecao('produtos')" class="menu-lateral_opcao">Produtos</li>
            <li onclick="mostrarSecao('usuarios')" class="menu-lateral_opcao">Usuários</li>
            <li class="menu-lateral_opcao"><a href="logout.php"
                    onclick="return confirm('Tem certeza que deseja sair?');">Sair</a></li>
        </ul>
    </aside>

    <main class="principal">
        <section class="principal_sessao campanhas-adm" id="campanhas">
            <h2 class="sessao_titulo">Campanhas</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="criar.png" alt="#">
                    <a href="form_campanha.php" class="opcao_botao">Criar Campanha</a>
                </div>
                <div class="sessao_opcao">
                    <img src="editar.png" alt="#">
                    <a href="lista_campanhas.php" class="opcao_botao">Ver Campanhas</a>
                </div>
            </div>
        </section>
        <section class="principal_sessao doacoes" id="doacoes">
            <h2 class="sessao_titulo">Doações</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="editar.png" alt="#">
                    <a href="lista_doacoes.php" class="opcao_botao">Ver Doações</a>
                </div>
            </div>
        </section>
        <section class="principal_sessao estatisticas ativa" id="estatisticas">
            <h2 class="sessao_titulo">Visão Geral</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="users.png" alt="#">
                    <div class="estatisticas_dados">
                        <h3 class="opcao_numero"><?php echo $totalUsuarios; ?></h3>
                        <p class="opcao_descricao">Usuários cadastrados</p>
                    </div>
                </div>
                <div class="sessao_opcao">
                    <img src="donations.png" alt="#">
                    <div class="estatisticas_dados">
                        <h3 class="opcao_numero"><?php echo $totalRecebidas; ?></h3>
                        <p class="opcao_descricao">Doações Recebidas</p>
                    </div>
                </div>
                <div class="sessao_opcao">
                    <img src="pending.png" alt="#">
                    <div class="estatisticas_dados">
                        <h3 class="opcao_numero"><?php echo $totalPendentes; ?></h3>
                        <p class="opcao_descricao">Doações Pendentes</p>
                    </div>
                </div>
            </div>
            <h2 class="sessao_titulo">Próximas Doações Agendadas</h2>
            <div class="sessao_opcoes">
                <?php if (mysqli_num_rows($doacoesProximas) > 0): ?>
                    <?php while ($d = mysqli_fetch_assoc($doacoesProximas)): ?>
                        <div class="sessao_opcao">
                            <div class="estatisticas_dados">
                                <div class="estatisticas_data">
                                    <img src="data.png" alt="#">
                                    <p class="opcao_data"><?= date("d/m", strtotime($d['data_doacao'])) ?></p>
                                </div>
                                <div class="estatisticas_dados-grupo">
                                    <p class="opcao_titulo">Doador</p>
                                    <p class="opcao_descricao"><?= htmlspecialchars($d['nome_usuario']) ?></p>
                                </div>
                                <div class="estatisticas_dados-grupo">
                                    <p class="opcao_titulo">Endereço</p>
                                    <p class="opcao_descricao"><?= htmlspecialchars(mb_strimwidth($d['endereco_usuario'], 0, 40, '...')) ?></p>
                                </div>
                                <div class="estatisticas_dados-grupo">
                                    <p class="opcao_titulo">Forma de Coleta</p>
                                    <p class="opcao_descricao"><?= htmlspecialchars($d['forma_entrega']) ?></p>
                                </div>
                                <br><br>
                                <a href="lista_doacoes.php?id_doacao=<?= $d['id_doacao'] ?>" class="campanha_link2">Ver
                                    Doação</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhuma doação pendente encontrada.</p>
                <?php endif; ?>
            </div>
            <h2 class="sessao_titulo">Nossos números até aqui</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="donations.png" alt="#">
                    <div class="estatisticas_dados">
                        <h3 class="opcao_numero"><?php echo $totalDoacoes; ?></h3>
                        <p class="opcao_descricao">Total de Doações</p>
                    </div>
                </div>
                <div class="sessao_opcao">
                    <img src="campanhaadm.png" alt="#">
                    <div class="estatisticas_dados">
                        <h3 class="opcao_numero"><?php echo $totalCampanhas; ?></h3>
                        <p class="opcao_descricao">Total de Campanhas</p>
                    </div>
                </div>
                <div class="sessao_opcao">
                    <img src="roupas.png" alt="#">
                    <div class="estatisticas_dados">
                        <h3 class="opcao_numero"><?php echo $totalProdutos; ?></h3>
                        <p class="opcao_descricao">Total de Produtos</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="principal_sessao ptodutos" id="produtos">
            <h2 class="sessao_titulo">Produtos</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="editar.png" alt="#">
                    <a href="lista_produtos.php" class="opcao_botao">Ver Produtos</a>
                </div>
            </div>
            <h2 class="sessao_titulo">Categorias</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="criar.png" alt="#">
                    <a href="form_categoria.php" class="opcao_botao">Criar Categoria</a>
                </div>
                <div class="sessao_opcao">
                    <img src="editar.png" alt="#">
                    <a href="lista_categorias.php" class="opcao_botao">Editar Categorias</a>
                </div>
            </div>

        </section>
        <section class="principal_sessao usuarios" id="usuarios">
            <h2 class="sessao_titulo">Usuários</h2>
            <div class="sessao_opcoes">
                <div class="sessao_opcao">
                    <img src="editar.png" alt="#">
                    <a href="lista_usuarios.php" class="opcao_botao">Ver Usuários</a>
                </div>
            </div>
        </section>
    </main>
    <script>
        function mostrarSecao(id) {
            // Esconde todas as seções
            document.querySelectorAll('.principal_sessao').forEach(sec => {
                sec.classList.remove('ativa');
            });

            // Mostra apenas a clicada
            document.getElementById(id).classList.add('ativa');

            // Remove destaque de todos os itens do menu
            document.querySelectorAll('.menu-lateral_opcao').forEach(item => {
                item.classList.remove('ativo');
            });

            // Adiciona destaque ao item do menu clicado
            event.target.classList.add('ativo');
        }
    </script>
    <?php
    if (isset($_SESSION['msg_campanha'])) {
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('" . addslashes($_SESSION['msg_campanha']) . "');
        });
    </script>";
        unset($_SESSION['msg_campanha']);
    }
    ?>
</body>

</html>