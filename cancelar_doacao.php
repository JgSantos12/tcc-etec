<?php
include_once "config.php";
include_once "verificar_sessao.php";

// 1️⃣ Verifica se há um ID válido
if (!isset($_GET['id'])) {
    $_SESSION['flash'] = ['mensagem' => 'Erro: Doação não especificada.'];
    header("Location: lista_doacoes.php");
    exit;
}

$id_doacao = intval($_GET['id']);

// 2️⃣ Verifica permissão
if ($usuario_logado == "usuario") {
    $verifica = mysqli_query($conexao, "SELECT id_usuario FROM doacoes WHERE id_doacao = $id_doacao");
    $dado = mysqli_fetch_assoc($verifica);

    if (!$dado || $dado['id_usuario'] != $_SESSION['id_usuario']) {
        $_SESSION['flash'] = ['mensagem' => 'Você não tem permissão para cancelar esta doação.'];
        header("Location: lista_doacoes.php");
        exit;
    }
}

// 3️⃣ Verifica se existe e está pendente
$busca = mysqli_query($conexao, "SELECT status_doacao FROM doacoes WHERE id_doacao = $id_doacao");
if (mysqli_num_rows($busca) == 0) {
    $_SESSION['flash'] = ['mensagem' => 'Doação não encontrada.'];
    header("Location: lista_doacoes.php");
    exit;
}

$dados = mysqli_fetch_assoc($busca);
if ($dados['status_doacao'] !== 'pendente') {
    $_SESSION['flash'] = ['mensagem' => 'Apenas doações pendentes podem ser canceladas.'];
    header("Location: lista_doacoes.php");
    exit;
}

// ✅ 4️⃣ Busca os produtos ligados a esta doação
$resultProdutos = mysqli_query($conexao, "SELECT id_produto FROM itens_doacao WHERE id_doacao = $id_doacao");
$produtos = [];
while ($row = mysqli_fetch_assoc($resultProdutos)) {
    $produtos[] = $row['id_produto'];
}

// ✅ 5️⃣ Apaga as relações primeiro
mysqli_query($conexao, "DELETE FROM itens_doacao WHERE id_doacao = $id_doacao");

// ✅ 6️⃣ Depois apaga os produtos ligados
if (!empty($produtos)) {
    $ids = implode(',', $produtos);
    mysqli_query($conexao, "DELETE FROM produtos WHERE id_produto IN ($ids)");
}

// ✅ 7️⃣ Marca a doação como cancelada
mysqli_query($conexao, "UPDATE doacoes SET status_doacao = 'cancelada' WHERE id_doacao = $id_doacao");

// ✅ 8️⃣ Mensagem e redirecionamento
$_SESSION['flash'] = ['mensagem' => 'Doação cancelada com sucesso! Todos os produtos foram removidos.'];
header("Location: lista_doacoes.php");
exit;
?>
