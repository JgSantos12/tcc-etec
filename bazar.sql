-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01-Dez-2025 às 12:55
-- Versão do servidor: 10.4.8-MariaDB
-- versão do PHP: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bazar`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `campanhas`
--

CREATE TABLE `campanhas` (
  `id_campanha` int(11) NOT NULL,
  `titulo_campanha` varchar(50) NOT NULL,
  `descricao` varchar(300) NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `imagem` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `campanhas`
--

INSERT INTO `campanhas` (`id_campanha`, `titulo_campanha`, `descricao`, `data_inicio`, `data_fim`, `imagem`) VALUES
(1, 'Doar Faz Bem', 'A campanha “Doar Faz Bem” acontece durante todo o ano e tem como objetivo incentivar a doação contínua de roupas, calçados e acessórios em bom estado. Todas as doações recebidas são destinadas ao Bazar Tenrikyo, que ajuda na manutenção das atividades da igreja e de seus projetos comunitários.', '2025-01-01', '2025-12-31', 'uploads/68f189e2832ed_campanhaanual.jpg'),
(2, 'Verão Solidário', 'Durante os meses mais quentes, o Bazar Tenrikyo realiza a campanha “Verão Solidário”, que incentiva a doação de roupas leves, calçados e acessórios típicos da estação. As doações ajudam a manter o bazar abastecido com itens ideais para o período, fortalecendo as atividades da comunidade.', '2025-10-01', '2026-03-01', 'uploads/68f18af5f0c53_campanhaverao.jpg'),
(3, 'Renove e Doe', 'Comece o novo ano com solidariedade! Separe aquelas roupas que não usa mais e doe ao Bazar Tenrikyo. Cada peça doada ajuda a manter as atividades da igreja e fortalece nossa corrente de generosidade e união.', '2025-10-01', '2026-01-31', 'uploads/68f18c42e3bfd_campanharenovar.jpg'),
(4, 'Campanha do Agasalho', 'Durante os meses frios, o Bazar Tenrikyo realiza a campanha Inverno Solidário, incentivando a doação de agasalhos, cobertores e calçados fechados. As doações mantêm o bazar abastecido com itens adequados à estação e ajudam a amparar quem mais precisa.', '2025-06-01', '2025-10-01', 'uploads/692d80a0eec0a_campanhaagasalho.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nome_categoria` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nome_categoria`) VALUES
(1, 'Camisetas / Camisas'),
(2, 'Bermudas / Calças'),
(3, 'Vestidos / Saias'),
(4, 'Blusas / Casacos'),
(5, 'Calçados'),
(6, 'Acessórios'),
(7, 'Outros');

-- --------------------------------------------------------

--
-- Estrutura da tabela `doacoes`
--

CREATE TABLE `doacoes` (
  `id_doacao` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_campanha` int(11) NOT NULL,
  `data_doacao` date NOT NULL,
  `status_doacao` varchar(15) NOT NULL,
  `observacao` varchar(300) NOT NULL,
  `forma_entrega` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `doacoes`
--

INSERT INTO `doacoes` (`id_doacao`, `id_usuario`, `id_campanha`, `data_doacao`, `status_doacao`, `observacao`, `forma_entrega`) VALUES
(1, 2, 1, '2025-12-04', 'pendente', '', 'entrega'),
(2, 2, 1, '2025-10-31', 'recebida', '', 'entrega'),
(3, 3, 1, '2025-11-07', 'recebida', '', 'entrega'),
(4, 4, 2, '2025-10-30', 'recebida', '', 'entrega'),
(5, 4, 2, '2025-11-27', 'cancelada', '', 'entrega'),
(7, 2, 2, '2025-11-12', 'recebida', '-', 'entrega'),
(8, 5, 3, '2025-12-03', 'pendente', '-', 'retirada'),
(9, 6, 3, '2025-12-01', 'recebida', '-', 'entrega'),
(10, 7, 3, '2025-11-21', 'recebida', '-', 'entrega'),
(11, 8, 2, '2025-12-05', 'pendente', '-', 'entrega'),
(12, 9, 2, '2025-11-30', 'recebida', '-', 'entrega'),
(13, 10, 1, '2025-12-03', 'pendente', '-', 'retirada'),
(14, 11, 2, '2025-12-03', 'pendente', '-', 'entrega'),
(15, 14, 4, '2025-09-11', 'recebida', '-', 'entrega');

-- --------------------------------------------------------

--
-- Estrutura da tabela `itens_doacao`
--

CREATE TABLE `itens_doacao` (
  `id_itens` int(11) NOT NULL,
  `id_doacao` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `itens_doacao`
--

INSERT INTO `itens_doacao` (`id_itens`, `id_doacao`, `id_produto`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 2, 4),
(5, 3, 5),
(6, 4, 6),
(9, 7, 9),
(10, 8, 10),
(11, 8, 11),
(12, 8, 12),
(13, 9, 13),
(14, 10, 14),
(15, 10, 15),
(16, 11, 16),
(17, 11, 17),
(18, 12, 18),
(19, 13, 19),
(20, 14, 20),
(21, 14, 21),
(22, 15, 22),
(23, 15, 23);

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos`
--

CREATE TABLE `produtos` (
  `id_produto` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `descricao` varchar(300) NOT NULL,
  `tamanho` varchar(5) NOT NULL,
  `sexo` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `produtos`
--

INSERT INTO `produtos` (`id_produto`, `id_categoria`, `descricao`, `tamanho`, `sexo`) VALUES
(1, 1, 'Camiseta de algodão azul, nova', 'M', 'unissex'),
(2, 2, 'Calça jeans masculina, confortável', '42', 'masculino'),
(3, 5, 'Tênis esportivo branco, pouco usado', '40', 'masculino'),
(4, 6, 'Mochila pequena de nylon, cor preta', '-', 'unissex'),
(5, 5, 'sapato nike em bom estado', '45', 'masculino'),
(6, 1, 'Camisa banda de rock confortável', 'GG', 'masculino'),
(8, 1, 'Camiseta regata branca sem estampa e em ótimas condições.', 'M', 'masculino'),
(9, 1, 'Camiseta regata branca sem estampa e em ótimas condições.', 'M', 'masculino'),
(10, 2, 'Calça jeans em ótimo estado', '48', 'masculino'),
(11, 1, 'Camiseta regata azul', 'M', 'masculino'),
(12, 4, 'Blusa de moletom preta em ótimo estado', 'M', 'unissex'),
(13, 3, 'Vestido verde com flores brancas em ótimo estado', 'P', 'feminino'),
(14, 4, 'Blusa moletom azul marinho em bom estado de conservação', 'G', 'unissex'),
(15, 6, 'Boné da seleção brasileira em bom estado de conservação', '-', 'unissex'),
(16, 5, 'Sapatilha em ótimo estado.', '34', 'feminino'),
(17, 5, 'Rasteirinha rosê em bom estado', '34', 'feminino'),
(18, 1, 'Camiseta regata branca.', 'M', 'masculino'),
(19, 5, 'Tênis preto em bom estado', '42', 'unissex'),
(20, 1, 'Camiseta da Seleção Brasileira original, em ótimo estado.', 'P', 'masculino'),
(21, 1, 'Camiseta do Manchester United original em bom estado de conservação.', 'P', 'masculino'),
(22, 4, 'Moletom Branco em ótimo estado', 'P', 'feminino'),
(23, 4, 'Moletom azul marinho em bom estado', 'PP', 'feminino');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome_usuario` varchar(60) NOT NULL,
  `telefone_usuario` varchar(14) NOT NULL,
  `email_usuario` varchar(100) NOT NULL,
  `endereco_usuario` varchar(200) NOT NULL,
  `admin` tinyint(1) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome_usuario`, `telefone_usuario`, `email_usuario`, `endereco_usuario`, `admin`, `senha`) VALUES
(1, 'Administrador', '(14)3492-1297', 'admin@gmail.com', 'Rua José Bonifácio, 410 - Vera Cruz - SP', 1, '$2y$10$URdFJTwxbIYHk3.nJhQnguQVWkMArMbU76ERtXPGOg8648.fNyZym'),
(2, 'João Gabriel Ferreira dos Santos', '(14)99661-7153', 'jgabrielferreiradsantos@gmail.com', 'Rua Tiradentes 1025, Gália - SP', 0, '$2y$10$xahk4vci91sfugDRuo1kcuTw71JWFAeHGDReDoCsuRXl75VwK3mhG'),
(3, 'Matheus Santos Rodrigues', '14981366584', 'matheusobaoba25@gmail.com', 'Rua Geraldo Pereira dos Santos - Jardim Sao lucas', 0, '$2y$10$M/mJZgWIK5Wr/ijL/JLipuHxMmOEAuXkmahHuZXzbaQg4AZgDcDii'),
(4, 'Vinicius da Silva Alves de Oliveira', '14991231079', 'viviobaoba157@gmail.com', 'Rua José Bonifacio 410, Vera Cruz sp', 0, '$2y$10$..9MWkMB7eIygVvMVzpOqOyJNqUAhsiXiXhP/byCbGOG4axC6OxFm'),
(5, 'Marcelo Andrade Pereira', '(14)99628-4412', 'marcelo.andrade@gmail.com', 'Rua das Laranjeiras, 182 – Centro, Vera Cruz – SP, CEP 17560-000', 0, '$2y$10$7P0nYxz82nSKr5ZpO3dUDOVkWoyqRhh1NJMH3.VgFq2Z/W2ftKMom'),
(6, 'Juliana Costa Ribeiro', '(14)98803-1279', 'juliana.ribeiro@gmail.com', 'Avenida Deputado Paulo Rodrigues, 905 – Jardim Primavera, Marília – SP, CEP 17519-010', 0, '$2y$10$Xquc9ni.ihcyHB5hzktC4uUZErmZLRQgbscp4yyihO.FVu5uOPCDG'),
(7, 'Tiago Moretti da Silva', '(14)99741-5226', 'tiago.ms@gmail.com', 'Rua Joaquim Gomes Barros, 57 – Vila Labiano, Garça – SP, CEP 17400-030', 0, '$2y$10$MP7xL3tfGpggexTX3053Wu6zd6ayZAhWfZp/.4qB2C5/9gkTTP9cS'),
(8, 'Renata Almeida Moura', '(14)98790-6614', 'renata.moura@gmail.com', 'Rua Antônio de Souza Lima, 244 – Centro, Gália – SP, CEP 17450-000', 0, '$2y$10$9cle/iFP16uDnPxmqlpq6ep6.FihAYwPztfDAjf1IFGC3tMEV7A9e'),
(9, 'José Henrique Cardoso', '(14)99177-3340', 'jose.henrique@gmail.com', 'Rua José Garcia Sanches, 321 – Distrito de Jafa (Garça) – SP, CEP 17405-000', 0, '$2y$10$7BB.1HGmh0kQKDFf2gj6k.QHJ.rfo6imJgisKd2/PuTtvIwUf.Lta'),
(10, 'Camila Duarte Fonseca', '(14)99792-4418', 'camila.fonseca@gmail.com', 'Rua Projetada A, 89 – Parque das Acácias, Vera Cruz – SP, CEP 17560-000', 0, '$2y$10$FIyXCatMLkDnYgBb4Wy5ieGw6h/fc46d/Y4eGNQLJaOrKU6cxnyUO'),
(11, 'Rodrigo Martins Ferraz', '(14)99112-7804', 'rodrigo.ferraz@gmail.com', 'Avenida Santo Antônio, 1201 – Alto Cafezal, Marília – SP, CEP 17501-030', 0, '$2y$10$tElUKaTJA8GHmRIG4M5UyusFGhpj5OLklaiS1Ai1ievukbf6BBHzG'),
(12, 'Daniela Freitas Nogueira', '(14)98862-5577', 'daniela.freitas@gmail.com', 'Rua das Orquídeas, 45 – Jardim São Lucas, Garça – SP, CEP 17400-080', 0, '$2y$10$Q2Z.x6z3LPl18KlTwEH9vueR.HLfD3FYP4dowC4HDBr/UoBurRjsq'),
(13, 'Felipe Souza Ramires', '(14)99651-7430', 'felipe.souza@gmail.com', 'Rua Antônio Balestra, 210 – Jardim América, Gália – SP, CEP 17450-000', 0, '$2y$10$FaAiO2WCTGT50TkNRpckFeTrHLEHHf6yQ2x3n2CULE0g3YL2NnyMi'),
(14, 'Larissa Tomazini Prado', '(14)99419-2831', 'larissa.prado@gmail.com', 'Rua Doutor Mário Carvalho, 377 – Distrito de Jafa (Garça) – SP, CEP 17405-000', 0, '$2y$10$EAzNBm2XqBmrYImWwIS0huQgZO.bU1PqqhhcH6Z.miJ5SoFhQ25Ym');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `campanhas`
--
ALTER TABLE `campanhas`
  ADD PRIMARY KEY (`id_campanha`);

--
-- Índices para tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Índices para tabela `doacoes`
--
ALTER TABLE `doacoes`
  ADD PRIMARY KEY (`id_doacao`),
  ADD KEY `doacao_usuario` (`id_usuario`),
  ADD KEY `doacao_campanha` (`id_campanha`);

--
-- Índices para tabela `itens_doacao`
--
ALTER TABLE `itens_doacao`
  ADD PRIMARY KEY (`id_itens`),
  ADD KEY `itens_doacao` (`id_doacao`),
  ADD KEY `itens_produto` (`id_produto`);

--
-- Índices para tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id_produto`),
  ADD KEY `categorias_produtos` (`id_categoria`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `campanhas`
--
ALTER TABLE `campanhas`
  MODIFY `id_campanha` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `doacoes`
--
ALTER TABLE `doacoes`
  MODIFY `id_doacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `itens_doacao`
--
ALTER TABLE `itens_doacao`
  MODIFY `id_itens` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id_produto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `doacoes`
--
ALTER TABLE `doacoes`
  ADD CONSTRAINT `doacao_campanha` FOREIGN KEY (`id_campanha`) REFERENCES `campanhas` (`id_campanha`),
  ADD CONSTRAINT `doacao_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Limitadores para a tabela `itens_doacao`
--
ALTER TABLE `itens_doacao`
  ADD CONSTRAINT `itens_doacao` FOREIGN KEY (`id_doacao`) REFERENCES `doacoes` (`id_doacao`),
  ADD CONSTRAINT `itens_produto` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id_produto`);

--
-- Limitadores para a tabela `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `categorias_produtos` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
