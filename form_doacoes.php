<?php
include 'config.php';
include 'verificar_sessao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['endereco_usuario'])) {
    $id_usuario = $_SESSION['id_usuario'];
    $sql = "SELECT endereco_usuario FROM usuarios WHERE id_usuario = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($row = $resultado->fetch_assoc()) {
        $_SESSION['endereco_usuario'] = $row['endereco_usuario'];
    }
    $stmt->close();
}

$id_campanha = $_GET['id_campanha'] ?? 1; // ou o ID padrão da campanha que quiser

// Pegando direto da sessão 
$endereco_usuario = $_SESSION['endereco_usuario'] ?? '';

// Buscar categorias do banco
$sql_categorias = "SELECT id_categoria, nome_categoria FROM categorias ORDER BY nome_categoria";
$result_categorias = $conexao->query($sql_categorias);

$categorias = [];
if ($result_categorias && $result_categorias->num_rows > 0) {
    while ($row = $result_categorias->fetch_assoc()) {
        $categorias[] = $row;
    }
}
?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Doação</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function atualizarNumeracao() {
            const itens = document.querySelectorAll('#produtos-container .produto-item');
            itens.forEach((item, index) => {
                item.querySelector('.doacoes_produto').textContent = `Produto ${index + 1}:`;
            });
        }

        function adicionarProduto() {
            const container = document.getElementById('produtos-container');

            const categorias = <?php echo json_encode($categorias); ?>;
            let options = '';
            categorias.forEach(cat => {
                options += `<option value="${cat.id_categoria}">${cat.nome_categoria}</option>`;
            });

            const div = document.createElement('div');
            div.classList.add('produto-item');
            div.innerHTML = `
                <div class="doacao_cabecalho">
                    <h4 class="doacoes_produto"></h4>
                </div>

                <div class="form_grupo">
                    <label class="form_label">Categoria do Produto: </label>
                    <select name="categoria[]" class="form_select">${options}</select>
                </div>

                <div class="form_grupo">
                    <label class="form_label">Descrição do Produto: </label>
                    <textarea name="descricao[]" class="form_textarea" required maxlength="300"></textarea>
                </div>

                <div class="doacoes_grupo">
                    <div class="form_grupo">
                        <label class="form_label">Tamanho do Produto: </label>
                        <input type="text" name="tamanho[]" class="form_input" required placeholder="Ex.: P ou 40/41" maxlength="5">
                    </div>

                    <div class="form_grupo">
                        <label class="form_label">Sexo: </label>
                        <select name="sexo[]" class="form_select">
                            <option value="feminino" class="form_opcao">Feminino</option>
                            <option value="masculino" class="form_opcao">Masculino</option>
                            <option value="unissex" class="form_opcao">Unissex</option>
                        </select>
                    </div>
                </div>

                <button type="button" class="removeritem">Remover item</button>
            `;

            div.querySelector('.removeritem').addEventListener('click', function () {
                removerProduto(div);
            });

            container.appendChild(div);
            atualizarNumeracao();
        }

        function removerProduto(div) {
            const container = document.getElementById('produtos-container');
            const itens = container.querySelectorAll('.produto-item');

            if (itens.length > 1) {
                div.remove();
                atualizarNumeracao();
            } else {
                alert("⚠️ Você precisa manter pelo menos um produto na doação.");
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.removeritem').forEach(btn => {
                btn.addEventListener('click', function () {
                    removerProduto(this.parentElement);
                });
            });

            atualizarNumeracao(); // inicial
        });
    </script>
</head>

<body>
    <header class="cabecalho">
        <div class="cabecalho_inicio">
                <img src="Bazar.png" alt="Ícone do Bazar da Igreja Tenrikyo Paulista" class="cabecalho_imagem">
        </div>

        <ul class="cabecalho_menu">
            <li><a href="index.php" class="cabecalho_menu_link">Início</a></li>

            <?php if ($usuario_logado == "usuario"): ?>
                <li><a href="lista_campanhas.php" class="cabecalho_menu_link">Campanhas</a></li>
                <li><a href="lista_doacoes.php" class="cabecalho_menu_link">Minhas Doações</a></li>
            <?php endif; ?>

            <li><a href="about.php" class="cabecalho_menu_link">Sobre o Projeto</a></li>

            <?php if ($usuario_logado == "usuario"): ?>
                <li><a href="perfil.php" class="cabecalho_menu_link perfil">Meu Perfil</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <main class="cadastro_main">
        <div class="cadastro_card doacoes_card">
            <h1 class="cadastro_titulo">Faça sua Doação</h1>
            <p class="cadastro_descricao">Junte-se à corrente de solidariedade</p>

            <form action="doacao.php" method="post">
                <div id="produtos-container">
                    <div class="produto-item">
                        <div class="doacao_cabecalho">
                            <h4 class="doacoes_produto">Produto 1:</h4>
                        </div>
                        <div class="form_grupo">
                            <label class="form_label">Categoria do Produto: </label>
                            <select name="categoria[]" class="form_select">
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo $cat['id_categoria']; ?>" class="form_opcao">
                                        <?php echo $cat['nome_categoria']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form_grupo">
                            <label class="form_label">Descrição do Produto: </label>
                            <textarea name="descricao[]" class="form_textarea" required maxlength="300"></textarea>
                        </div>

                        <div class="doacoes_grupo">
                            <div class="form_grupo">
                                <label class="form_label">Tamanho do Produto: </label>
                                <input type="text" name="tamanho[]" class="form_input" required
                                    placeholder="Ex.: P ou 40/41" maxlength="5">
                            </div>

                            <div class="form_grupo">
                                <label class="form_label">Sexo: </label>
                                <select name="sexo[]" class="form_select">
                                    <option value="feminino" class="form_opcao">Feminino</option>
                                    <option value="masculino" class="form_opcao">Masculino</option>
                                    <option value="unissex" class="form_opcao">Unissex</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="removeritem">Remover
                            item</button>

                    </div>
                </div>

                <div class="doacoes_grupo">
                    <div class="form_grupo">
                        <label for="data_doacao" class="form_label">Data da Doação: </label>
                        <input type="date" name="data_doacao" id="data_doacao" class="form_input form_data" required>
                    </div>

                <input type="hidden" id="endereco_usuario" value="<?php echo htmlspecialchars($endereco_usuario, ENT_QUOTES, 'UTF-8'); ?>">


                    <div class="form_grupo forma_entrega_grupo">
                        <label for="forma_entrega" class="form_label">
                            Forma de Entrega:
                            <span class="tooltip">
                                <img src="simbolo-de-informacao.png" alt="Informação" class="form_informacao_icone">
                                <span class="tooltip_text">
                                    - Entrega: O doador leva a doação até o bazar na data estipulada por ele;<br>
                                    - Retirada: A equipe do bazar buscará a doação no endereço fornecido em seu cadastro
                                    (Disponível apenas para a cidade de Vera-cruz);
                                </span>
                            </span>
                        </label>
                        <select name="forma_entrega" id="forma_entrega" class="form_select">
                            <option value="entrega" class="form_opcao">Entrega</option>
                            <option value="retirada" class="form_opcao">Retirada</option>
                        </select>
                    </div>
                </div>

                <div class="form_grupo">
                    <label for="observacoes" class="form_label">Observações: </label>
                    <textarea name="observacoes" id="observacoes" class="form_textarea" required
                        maxlength="300"></textarea>
                </div>

                <input type="hidden" name="id_campanha" value="<?php echo $id_campanha; ?>">

                <button type="button" onclick="adicionarProduto()" class="form_botao form_botao2">Adicionar
                    itens</button>
                <button type="submit" class="form_botao">Doar</button>

            </form>
        </div>
    </main>
</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const enderecoInput = document.getElementById('endereco_usuario');
    const formaEntrega = document.getElementById('forma_entrega');
    const retiradaOption = formaEntrega.querySelector('option[value="retirada"]');

    if (enderecoInput) {
        // Converte para minúsculas e remove acentos
        let endereco = enderecoInput.value.toLowerCase()
            .normalize("NFD") // separa acentos
            .replace(/[\u0300-\u036f]/g, "") // remove acentos
            .replace(/\s+/g, " "); // remove espaços duplos

        // Verifica se contém "vera cruz" (com ou sem hífen, e opcionalmente com SP)
        const regexVeraCruz = /\bvera[\s-]*cruz\b.*(sp|s\.p\.)?/i;

        if (regexVeraCruz.test(endereco)) {
            // ✅ Está em Vera Cruz — mantém a retirada liberada
            retiradaOption.disabled = false;
        } else {
            // 🚫 Não é de Vera Cruz — bloqueia retirada
            retiradaOption.disabled = true;
            retiradaOption.textContent += " (Disponível apenas em Vera Cruz)";
            formaEntrega.value = "entrega";
        }

        console.log("Endereço detectado:", endereco); // pode remover depois, serve pra debug
    }
});
</script>

</html>