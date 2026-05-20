<?php
include_once 'verificar_sessao.php';
include_once 'config.php';

$sql = "SELECT nome_usuario, email_usuario, endereco_usuario, telefone_usuario 
        FROM usuarios 
        WHERE id_usuario = $id_usuario 
        LIMIT 1";
$result = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Meu Perfil</title>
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

    <main class="cadastro_main">
        <div class="perfil_card">
            <div class="perfil_perfil">
                <img src="IconProfile.png" alt="Imagem padrão de usuário" class="perfil_img">
                <h3 class="perfil_nome"><?php echo htmlspecialchars($usuario['nome_usuario']); ?></h3>
                <p class="perfil_email"><?php echo htmlspecialchars($usuario['email_usuario']); ?></p>
                
                <div class="perfil_acoes">
                    <!-- Exibe o botão "Ver Minhas Doações" apenas para usuários -->
                    <?php if ($usuario_logado == "usuario"): ?>
                        <a href="lista_doacoes.php" class="campanha_link2 perfil_botao">Ver Minhas Doações</a>
                    <?php endif; ?>

                    <a href="editar_perfil.php" class="campanha_link2 perfil_botao">Editar Perfil</a>
                    
                    <button class="campanha_link2 perfil_botao" onclick="confirmLogout()">Sair</button>

                    <script>
                        function confirmLogout() {
                            if (confirm("Tem certeza que deseja sair?")) {
                                window.location.href = 'logout.php';
                            }
                        }
                    </script>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
