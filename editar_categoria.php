<?php
include_once "config.php";
session_start();

// verifica se é admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID da categoria não informado.");
}

$id_categoria = intval($_GET['id']);
$result = mysqli_query($conexao, "SELECT * FROM categorias WHERE id_categoria = $id_categoria");
$categoria = mysqli_fetch_assoc($result);

if (!$categoria) {
    die("Categoria não encontrada.");
}

// Atualiza ao enviar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_nome = trim($_POST['nome_categoria']);

    if (!empty($novo_nome)) {
        // Verifica duplicidade
        $check = mysqli_query($conexao, "SELECT * FROM categorias WHERE LOWER(nome_categoria) = LOWER('$novo_nome') AND id_categoria != $id_categoria");
        if (mysqli_num_rows($check) > 0) {
            $erro = "Já existe uma categoria com esse nome.";
        } else {
            $sql = "UPDATE categorias SET nome_categoria = '$novo_nome' WHERE id_categoria = $id_categoria";
            if (mysqli_query($conexao, $sql)) {
                $_SESSION['flash'] = ['mensagem' => "✅ Categoria editada com sucesso!"];
                header("Location: lista_categorias.php");
                exit;
            } else {
                $erro = "Erro ao atualizar categoria.";
            }
        }
    } else {
        $erro = "O nome da categoria não pode estar vazio.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria</title>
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
            <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>
            <li><a href="#" class="cabecalho_menu_link perfil">Meu Perfil</a></li>
        </ul>
    </header>
    <main class="cadastro_main">
        <div class="cadastro_card">
            <h1 class="cadastro_titulo">Editar Categoria</h1>

            <?php if (isset($erro)): ?>
                <p class="erro"><?php echo $erro; ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form_grupo">
                    <label for="nome_categoria" class="form_label">Novo nome da categoria:</label>
                    <input type="text" name="nome_categoria" id="nome_categoria" class="form_input"
                        value="<?php echo htmlspecialchars($categoria['nome_categoria']); ?>" required maxlength="50">
                </div>
                <div class="form_acoes">
                    <button type="submit" class="form_botao">Salvar Alterações</button>
                    <a href="lista_categorias.php" class="form_botao2">Voltar</a>
                </div>
            </form>
        </div>
    </main>
</body>

</html>