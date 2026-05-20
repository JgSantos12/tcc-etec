<?php
include 'config.php';
include 'verificar_sessao.php';

// 1️⃣ Verificar login
if (!isset($_SESSION['id_usuario'])) {
    die("Você precisa estar logado para fazer uma doação.");
}

// 2️⃣ Verificar id da campanha
if (!isset($_POST['id_campanha'])) {
    die("ID da campanha não informado.");
}

$id_campanha = (int)$_POST['id_campanha'];
$id_usuario = $_SESSION['id_usuario'];
$data_doacao = $_POST['data_doacao'] ?? date('Y-m-d');
$observacoes = $_POST['observacoes'] ?? '';
$forma_entrega = $_POST['forma_entrega'] ?? '';

// 3️⃣ Capturar produtos enviados
$categorias = $_POST['categoria'] ?? [];
$descricoes = $_POST['descricao'] ?? [];
$tamanhos = $_POST['tamanho'] ?? [];
$sexos = $_POST['sexo'] ?? [];

if (empty($categorias) || !is_array($categorias)) {
    die("Nenhum produto enviado ou formato inválido.");
}

// 4️⃣ Inserir doação
$sql_doacao = "INSERT INTO doacoes (id_usuario, id_campanha, status_doacao, data_doacao, observacao, forma_entrega)
               VALUES (?, ?, 'pendente', ?, ?, ?)";
$stmt = $conexao->prepare($sql_doacao);
$stmt->bind_param("iisss", $id_usuario, $id_campanha, $data_doacao, $observacoes, $forma_entrega);
$stmt->execute();
$id_doacao = $stmt->insert_id;

// 5️⃣ Inserir produtos válidos
for ($i = 0; $i < count($categorias); $i++) {
    $id_categoria = (int)$categorias[$i];
    $descricao = trim($descricoes[$i] ?? '');
    $tamanho = trim($tamanhos[$i] ?? '');
    $sexo = trim($sexos[$i] ?? '');

    // Pular produtos sem categoria ou descrição
    if ($id_categoria <= 0 || $descricao === '') {
        continue;
    }

    // Inserir produto
    $sql_produto = "INSERT INTO produtos (id_categoria, descricao, tamanho, sexo) VALUES (?, ?, ?, ?)";
    $stmt_prod = $conexao->prepare($sql_produto);
    $stmt_prod->bind_param("isss", $id_categoria, $descricao, $tamanho, $sexo);
    $stmt_prod->execute();
    $id_produto = $stmt_prod->insert_id;

    // Vincular produto à doação
    $sql_item = "INSERT INTO itens_doacao (id_produto, id_doacao) VALUES (?, ?)";
    $stmt_item = $conexao->prepare($sql_item);
    $stmt_item->bind_param("ii", $id_produto, $id_doacao);
    $stmt_item->execute();
}

// 6️⃣ Mensagem de sucesso com pop-up e redirecionamento
echo "<script>
    alert('Doação efetuada com sucesso!');
    window.location.href = 'index.php';
</script>";
?>
