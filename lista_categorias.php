<?php
include_once "config.php";
session_start();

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
    <title>Bazar Tenrikyo - Listar Categorias</title>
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
        <h2 class="lista_titulo">
            Categorias
            <span class="tooltip">
                <img src="simbolo-de-informacao.png" class="form_informacao_icone">
                <span class="tooltip_text">
                    Só é possível excluir categorias que não tenham produtos registrados!
                </span>
            </span>
        </h2>
        <div class="table-container" id="tableView">
            <table class="table">
                <thead>
                    <tr>
                        <th>
                            ID
                        </th>
                        <th>
                            Categoria
                        </th>
                        <th>
                            Ações
                        </th>
                </thead>
                <tbody id="productTableBody">
                    <?php
                    $result = mysqli_query($conexao, "
    SELECT c.*, 
           COUNT(p.id_produto) AS qtd_produtos
    FROM categorias c
    LEFT JOIN produtos p ON c.id_categoria = p.id_categoria
    GROUP BY c.id_categoria
    ORDER BY c.id_categoria ASC
");

                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['id_categoria'];
                        $nome = htmlspecialchars($row['nome_categoria']);
                        $qtd = (int) $row['qtd_produtos'];

                        echo "<tr class='lista_linha'>";
                        echo "<td class='lista_texto'>{$id}</td>";
                        echo "<td class='lista_texto'>{$nome}</td>";
                        echo "<td class='lista_texto'>";

                        // botão editar (sempre disponível)
                        echo "<a href='editar_categoria.php?id={$id}' class='lista_editar'>Editar</a>";

                        // botão excluir (apenas se não houver produtos)
                        if ($qtd === 0) {
                            echo "<a href='excluir_categoria.php?id={$id}' 
                 onclick=\"return confirm('Tem certeza que deseja excluir esta categoria?');\" 
                 class='lista_excluir'>Excluir</a>";
                        }

                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        </div>
    </main>
</body>

</html>