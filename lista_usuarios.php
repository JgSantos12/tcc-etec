<?php
include_once "config.php";
include_once "verificar_sessao.php";

// 🔒 Garante que apenas administradores acessem
if ($usuario_logado != "admin") {
    header("Location: index.php");
    exit;
}

// 📌 Captura o termo de busca (se houver)
$busca_nome = isset($_GET['busca_nome']) ? mysqli_real_escape_string($conexao, $_GET['busca_nome']) : '';

// ✅ Atualização do tipo de usuário
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_usuario'], $_POST['tipo_usuario'])) {
    $id_usuario = intval($_POST['id_usuario']);
    $tipo_usuario = ($_POST['tipo_usuario'] === 'admin') ? 1 : 0;

    // ⚠️ Impede alterar o admin primordial
    $email_primordial = "admin@gmail.com";
    $verifica = mysqli_query($conexao, "SELECT email_usuario FROM usuarios WHERE id_usuario = $id_usuario");
    $dados = mysqli_fetch_assoc($verifica);

    if ($dados && $dados['email_usuario'] !== $email_primordial) {
        mysqli_query($conexao, "UPDATE usuarios SET admin = $tipo_usuario WHERE id_usuario = $id_usuario");
    }

    header("Location: lista_usuarios.php");
    exit;
}

// 📋 Consulta filtrada (com ou sem busca)
$sql = "SELECT id_usuario, nome_usuario, email_usuario, telefone_usuario, endereco_usuario, admin 
        FROM usuarios";
if (!empty($busca_nome)) {
    $sql .= " WHERE nome_usuario LIKE '%$busca_nome%'";
}
$sql .= " ORDER BY nome_usuario ASC";

$result = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Usuários</title>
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

    <main class="lista_main">
        <h2 class="lista_titulo">Usuários Cadastrados</h2>

        <!-- 🔍 Barra de pesquisa -->
        <div class="filtros_secao">
            <form method="GET" class="filtro-doacoes">
                <div class="filtro_pesquisa">
                    <img src="pesquisa.png" class="search-icon">
                    <input type="text" name="busca_nome" placeholder="Pesquisar por nome..."
                        value="<?php echo htmlspecialchars($busca_nome); ?>" class="pesquisa_pesquisa">
                </div>
                <div class="filtros_opcoes">
                    <button type="submit" class="filtro_botao">Buscar</button>
                    <?php if (!empty($busca_nome)): ?>
                        <a href="lista_usuarios.php" class="limpar_link">Limpar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <div class="card-content">
                            <img src="users.png" alt="Ícone do Usuário" class="card_icon">

                            <h3 class="card_titulo roxo"><?php echo htmlspecialchars($row['nome_usuario']); ?></h3>

                            <div class="card_dados-grupo2">
                                <strong>Email:</strong>
                                <p><?php echo htmlspecialchars($row['email_usuario']); ?></p>
                            </div>
                            <div class="card_dados-grupo2">
                                <strong>Endereço:</strong>
                                <p><?php echo htmlspecialchars($row['endereco_usuario']); ?></p>
                            </div>

                            <div class="card_dados-div">
                                <div class="card_dados-grupo">
                                    <strong>Telefone:</strong>
                                    <p><?php echo htmlspecialchars($row['telefone_usuario']); ?></p>
                                </div>
                                <div class="card_dados-grupo">
                                    <strong>Tipo:</strong>
                                    <p><?php echo ($row['admin'] == 1) ? 'Administrador' : 'Usuário'; ?></p>
                                </div>
                            </div>

                            <div class="card_botoes">
                                <a href="lista_doacoes.php?id_usuario=<?php echo $row['id_usuario']; ?>"
                                    class="card_botao fundo_roxo">Ver Doações</a>

                                <?php if ($row['email_usuario'] !== 'admin@gmail.com'): ?>
                                    <button class="card_botao fundo_azul editarTipoBtn">Editar</button>

                                    <!-- Form escondido -->
                                    <form method="POST" class="form-editar-tipo" style="display:none;">
                                        <input type="hidden" name="id_usuario" value="<?php echo $row['id_usuario']; ?>">
                                        <select name="tipo_usuario" required class="form_select">
                                            <option value="usuario" <?php if ($row['admin'] == 0)
                                                echo 'selected'; ?>>Usuário</option>
                                            <option value="admin" <?php if ($row['admin'] == 1)
                                                echo 'selected'; ?>>Administrador
                                            </option>
                                        </select>
                                        <button type="submit" class="form_botao">Salvar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Nenhum usuário encontrado.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const botoes = document.querySelectorAll(".editarTipoBtn");
            botoes.forEach(botao => {
                botao.addEventListener("click", function () {
                    const form = this.nextElementSibling;
                    form.style.display = form.style.display === "none" || form.style.display === "" ? "block" : "none";
                });
            });
        });
    </script>
</body>

</html>