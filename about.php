<?php
include_once 'verificar_sessao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bazar Tenrikyo - Sobre nós</title>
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
            <?php endif; ?>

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
        <section class="aboutus_banner banner">
            <h2 class="aboutus_banner_texto">
                Desenvolvedores
            </h2>
        </section>

        <section class="aboutus">
            <div class="aboutus_texto">
                <h2 class="aboutus_titulo">Sobre o Bazar</h2>
                <p class="aboutus_descricao">O bazar da Igreja Tenrikyo Paulista teve início como uma alternativa para
                    enfrentar dificuldades financeiras e garantir a manutenção da instituição. Realizado inicialmente em
                    uma esquina próxima à Feira de Marília, o evento contava com doações de roupas, calçados, brinquedos
                    e outros itens, todos vendidos a preços acessíveis.

                    A montagem era simples, com mesas improvisadas, e a participação dos fiéis era essencial — muitos
                    contribuíam com lanches e apoio nas vendas, criando um ambiente acolhedor e colaborativo. Em
                    especial nos meses frios, as vendas de roupas de inverno, em bom estado e de qualidade, se
                    destacavam.

                    Com o tempo, o bazar se consolidou não apenas como fonte de recursos, mas também como espaço de
                    convivência e fortalecimento dos laços comunitários. Atualmente, permanece com o propósito de
                    arrecadar fundos para a manutenção e melhorias da igreja, promovendo o espírito de solidariedade e
                    união entre seus membros.</p>
            </div>
        </section>
        <div style="margin-left: 5vw;" class="aboutus_texto">
            <h2 class="aboutus_titulo">Conheça o Bazar</h2>
        </div>
        <section class="galeria">
            <div class="galeria_item"><img src="bazarcabideiro.jfif" alt="" class="img1">
                <p class="galeria_legenda">Área de Roupas Sociais</p>
            </div>
            <div class="galeria_item"><img src="bazarcalçados.jfif" alt="" class="img2">
                <p class="galeria_legenda">Área dos Calçados</p>
            </div>
            <div class="galeria_item"><img src="bazarfundo.jfif" alt="" class="img3">
                <p class="galeria_legenda">Visão do Fundo</p>
            </div>
        </section>
        <section class="galeria">
            <div class="galeria_item">
                <img src="Panoramica.jfif" alt="">
                <p class="galeria_legenda">Visão Panorâmica</p>
            </div>
        </section>
        <section class="galeria">
            <div class="galeria_item"><img src="Cabideiro.jfif" alt="" class="img1">
                <p class="galeria_legenda">Área dos Vestidos</p>
            </div>
            <div class="galeria_item"><img src="calcas.jfif" alt="" class="img2">
                <p class="galeria_legenda">Área das Calças</p>
            </div>
            <div class="galeria_item"><img src="variados.jpeg" alt="" class="img3">
                <p class="galeria_legenda">Área dos Variados</p>
            </div>
        </section>
        <br><br><br><br>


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
                        <a href="https://www.tenrikyo.org.br/home"
                            class="footer_link" target="_blank">Saiba mais</a>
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

</html>