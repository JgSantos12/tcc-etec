<?php
include_once "config.php";
include_once "verificar_sessao.php";

if ($usuario_logado == "admin") {
    // Admin vê todas as campanhas
    $sql = "
        SELECT 
            c.*, 
            SUM(CASE WHEN d.status_doacao = 'recebida' THEN 1 ELSE 0 END) AS total_doacoes
        FROM campanhas c
        LEFT JOIN doacoes d ON c.id_campanha = d.id_campanha
        GROUP BY c.id_campanha
        ORDER BY c.id_campanha ASC
    ";
} else {
    // Usuário/visitante vê apenas campanhas ativas
    $sql = "
        SELECT 
            c.*, 
            SUM(CASE WHEN d.status_doacao = 'recebida' THEN 1 ELSE 0 END) AS total_doacoes
        FROM campanhas c
        LEFT JOIN doacoes d ON c.id_campanha = d.id_campanha
        WHERE c.data_inicio <= CURDATE() AND c.data_fim >= CURDATE()
        GROUP BY c.id_campanha
        ORDER BY c.id_campanha ASC
    ";
}

$result = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Listar Campanhas</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
        </div>
        <ul class="cabecalho_menu">
            <?php if ($usuario_logado == "usuario" || $usuario_logado == "visitante"): ?>
                <li><a href="index.php" class="cabecalho_menu_link">Início</a></li>
            <?php endif; ?>

            <?php if ($usuario_logado == "usuario" || $usuario_logado == "visitante"): ?>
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
                <li><a href="form_login.php" class="cabecalho_menu_link perfil">Login</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <main class="lista_main">
        <h2 class="lista_titulo">Campanhas</h2>
        <div class="card-container">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <?php
                    $imagem = $row['imagem'];
                    if (!empty($imagem)) {
                        if (strpos($imagem, 'uploads/') === 0) {
                            $src = $imagem;
                        } else {
                            $src = "uploads/" . $imagem;
                        }
                    } else {
                        $src = "placeholder.jpg";
                    }
                    ?>
                    <img src="<?php echo $src; ?>" alt="Imagem da campanha">

                    <div class="card-content">
                        <h3 class="card_titulo"><?php echo htmlspecialchars($row['titulo_campanha']); ?></h3>
                        <p class="card_descricao">
                            <?php
                            $desc = htmlspecialchars($row['descricao']);
                            echo $desc;
                            ?>
                        </p>
                        <div class="card_datas">
                            <div class="card_datas-datas">
                                <strong class="card_realce1">Início:
                                </strong>
                                <p><?php echo date("d/m/Y", strtotime($row['data_inicio'])); ?></p>
                            </div>
                            <div class="card_datas-datas2">
                                <strong class="card_realce2">Fim:
                                </strong>
                                <p><?php echo date("d/m/Y", strtotime($row['data_fim'])); ?></p>
                            </div>
                        </div>
                        <div class="card_total">
                            <strong>Doações recebidas:</strong>
                            <p class="card_quantidade"><?php echo $row['total_doacoes']; ?>
                            </p>
                        </div>
                        <div class="card_acoes">
                            <?php if ($usuario_logado == "admin"): ?>
                                <a href="editar_campanha.php?id=<?php echo $row['id_campanha']; ?>"
                                    class="fundo_azul card_botao">Editar</a>

                                <a href="lista_doacoes.php?id_campanha=<?php echo $row['id_campanha']; ?>"
                                    class="card_botao fundo_roxo">Ver Doações</a>


                                <a href="excluir_campanha.php?id=<?php echo $row['id_campanha']; ?>"
                                    onclick="return confirm('Tem certeza que deseja excluir?');"
                                    class="card_botao fundo_vermelho">Excluir</a>
                            <?php elseif ($usuario_logado == "usuario"): ?>
                                <a href="form_doacoes.php?id_campanha=<?php echo $row['id_campanha']; ?>"
                                    class="campanha_link2">Doar Agora</a>
                            <?php else: ?>
                                <a href='form_login.php?motivo=doacao' class='campanha_link2'>Doar Agora</a>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</body>




</html>