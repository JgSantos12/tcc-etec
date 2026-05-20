<?php
include_once "config.php";
include_once "verificar_sessao.php";

// Verifica se o ID da campanha foi enviado
if (!isset($_GET['id'])) {
    die("ID da campanha não informado.");
}

$id_campanha = (int)$_GET['id'];

// Verifica se a campanha existe
$sql_verifica = "SELECT imagem FROM campanhas WHERE id_campanha = $id_campanha";
$result = mysqli_query($conexao, $sql_verifica);

if (mysqli_num_rows($result) == 0) {
    die("Campanha não encontrada.");
}

$campanha = mysqli_fetch_assoc($result);
$imagem = $campanha['imagem'];

// Verifica se há doações vinculadas à campanha
$sql_check_doacoes = "SELECT COUNT(*) AS total FROM doacoes WHERE id_campanha = $id_campanha";
$res_check = mysqli_query($conexao, $sql_check_doacoes);
$row_check = mysqli_fetch_assoc($res_check);

if ($row_check['total'] > 0) {
    echo "<script>
            alert('Não é possível excluir esta campanha, pois há doações vinculadas a ela.');
            window.location.href = 'lista_campanhas.php';
          </script>";
    exit;
}

// Exclui a campanha
$sql_delete = "DELETE FROM campanhas WHERE id_campanha = $id_campanha";

if (mysqli_query($conexao, $sql_delete)) {
    // Remove a imagem associada, se existir
    if (!empty($imagem) && file_exists($imagem)) {
        unlink($imagem);
    }

    echo "<script>
            alert('Campanha excluída com sucesso!');
            window.location.href = 'lista_campanhas.php';
          </script>";
} else {
    echo "<script>
            alert('Erro ao excluir campanha: " . mysqli_error($conexao) . "');
            window.location.href = 'lista_campanhas.php';
          </script>";
}
?>
