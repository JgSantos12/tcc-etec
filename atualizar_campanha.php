<?php
include_once "config.php";
include_once "verificar_sessao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_campanha = $_POST['id_campanha'];
    $titulo = mysqli_real_escape_string($conexao, $_POST['titulo_campanha']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];

    // Busca imagem atual
    $sql_imagem = "SELECT imagem FROM campanhas WHERE id_campanha = $id_campanha";
    $result_imagem = mysqli_query($conexao, $sql_imagem);
    $campanha = mysqli_fetch_assoc($result_imagem);
    $imagem_atual = $campanha['imagem'];

    // Verifica se uma nova imagem foi enviada
    if (!empty($_FILES['imagem']['name'])) {
        $nomeArquivo = uniqid() . "_" . $_FILES['imagem']['name'];
        $caminho = "uploads/" . $nomeArquivo;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
            $imagem = $caminho;

            // Remove imagem antiga se for diferente da padrão
            if (!empty($imagem_atual) && file_exists($imagem_atual)) {
                unlink($imagem_atual);
            }
        } else {
            $imagem = $imagem_atual;
        }
    } else {
        $imagem = $imagem_atual; // mantém imagem anterior
    }

    // Atualiza campanha
    $sql_update = "
        UPDATE campanhas 
        SET titulo_campanha = '$titulo', descricao = '$descricao',
            data_inicio = '$data_inicio', data_fim = '$data_fim', imagem = '$imagem'
        WHERE id_campanha = $id_campanha
    ";

    if (mysqli_query($conexao, $sql_update)) {
        echo "<script>alert('Campanha atualizada com sucesso!'); window.location='lista_campanhas.php';</script>";
    } else {
        echo "<script>alert('Erro ao atualizar campanha: " . mysqli_error($conexao) . "'); window.history.back();</script>";
    }
}
?>
