<?php
include_once 'verificar_sessao.php';
include_once 'config.php'
    ?>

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

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Tela Inicial</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
            <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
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

    <main>
        <section class="banner">
            <?php if ($usuario_logado == "usuario" || $usuario_logado == "admin"): ?>

                <h2 class="banner_boasvindas">
                    Bem-vindo, <?php echo htmlspecialchars($nome_usuario); ?>!
                </h2>

            <?php else: ?>
                <h2 class="banner_boasvindas">
                    Bem-vindo ao Bazar Tenrikyo!
                </h2>
            <?php endif; ?>

            <?php if ($usuario_logado == "usuario"): ?>
                <p class="banner_texto">
                    Faça parte da corrente de solidariedade. <br> Veja as campanhas ativas e contribua.
                </p>
                <a href="lista_campanhas.php" class="banner_link">
                    Ver Campanhas
                </a>
            <?php endif; ?>

            <?php if ($usuario_logado == "visitante"): ?>
                <p class="banner_texto">
                    Faça parte da corrente de solidariedade. <br> Cadastre-se agora e comece a contribuir.
                </p>
                <a href="form_cadastro.php" class="banner_link">
                    Cadastre-se
                </a>
            <?php endif; ?>

            <?php if ($usuario_logado == "admin"): ?>
                <p class="banner_texto">
                    Gerencie usuários, campanhas e doações de forma simples e centralizada.
                </p>
                <a href="administrador.php" class="banner_link">
                    Painel do Administrador
                </a>
            <?php endif; ?>
        </section>

        <?php if ($usuario_logado == "visitante" || $usuario_logado == "usuario"): ?>
            <section class="campanhas">
                <h2 class="campanhas_titulo">Campanhas em andamento</h2>
                <div class="campanhas_campanhas">

                    <?php
                    // Busca as campanhas ativas (ainda não encerradas)
                    $sql = "SELECT * FROM campanhas WHERE data_fim >= CURDATE() ORDER BY data_inicio DESC LIMIT 3";
                    $result = mysqli_query($conexao, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<div class='campanha'>";

                            // imagem
                            if (!empty($row['imagem'])) {
                                echo "<img src='" . $row['imagem'] . "' alt='' class='campanha_imagem'>";
                            } else {
                                echo "<img src='default.jpg' alt='Campanha' class='campanha_imagem'>"; // imagem padrão
                            }
                            // Título
                            echo "<h3 class='campanha_titulo'>" . $row['titulo_campanha'] . "</h3>";
                            // Descrição
                            $descricao_curta = mb_strimwidth($row['descricao'], 0, 120, "...");
                            echo "<p class='campanha_descricao'>" . $descricao_curta . "</p>";
                            // Botões
                            if ($usuario_logado == "usuario" || $usuario_logado == "admin") {
                                echo "<a href='form_doacoes.php?id_campanha=" . $row['id_campanha'] . "' class='campanha_link2'>Doar Agora</a>";

                            } else {
                                echo "<a href='form_login.php?motivo=doacao' class='campanha_link2'>Doar Agora</a>";
                            }
                            echo "<a href='lista_campanhas.php' class='campanha_link'>Saiba Mais</a>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p>Nenhuma campanha ativa no momento.</p>";
                    }
                    ?>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <footer>
        <div class="footer_content">
            <div class="footer_content_flex">
                <div class="footer_box">
                    <h4>Contato</h4>
                    <div class="footer_box_content">
                        <p>(14) 3492-1297</p>
                        <a href="https://www.google.com/maps/place/Igreja+Tenrikyo+Paulista/@-22.2222217,-49.8289981,17z/data=!3m1!4b1!4m6!3m5!1s0x94bfc56da929c64f:0x84d037cb80da4294!8m2!3d-22.2222267!4d-49.8264232!16s%2Fg%2F1yfj9h91t?entry=ttu&g_ep=EgoyMDI1MDgxOS4wIKXMDSoASAFQAw%3D%3D"
                            target="_blank" class="footer_link">Rua José Bonifácio 410, Vera Cruz - SP</a>
                    </div>
                </div>
                <hr>
                <div class="footer_box">
                    <h4>Redes Sociais</h4>
                    <div class="footer_box_content">
                        <a href="https://www.facebook.com/p/Igreja-Tenrikyo-Paulista-100069727553401/?locale=pt_BR"
                            class="footer_link" target="_blank">Facebook</a>
                    </div>
                </div>
                <hr>
                <div class="footer_box">
                    <h4>Mais informações</h4>
                    <div class="footer_box_content">
                        <a href="https://www.tenrikyo.org.br/home" class="footer_link" target="_blank">Saiba mais</a>
                    </div>
                </div>
            </div>
            <div class="creditos">
                <p>© 2025 Bazar Tenrikyo</p>
                <p>Projeto desenvolvido como TCC - Curso de Desenvolvimento de Sistemas</p>
                <p>Desenvolvido por João Gabriel, Mamoru, Matheus e Vinicius - 2025</p>
            </div>
        </div>
    </footer>
</body>

<?php
if (isset($_SESSION['msg_logout'])) {
    $msg = addslashes($_SESSION['msg_logout']);
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('$msg');
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 2000);
        });
    </script>";
    unset($_SESSION['msg_logout']);
}
?>

</html>