-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06/12/2026 às 14:22
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `albergue_sralmeida`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cama`
--

CREATE TABLE `cama` (
  `id` varchar(60) NOT NULL,
  `nome_quarto` varchar(50) NOT NULL,
  `tipo` enum('SOLTEIRO','BELICHE_SUPERIOR','BELICHE_INFERIOR') NOT NULL,
  `posicao` enum('PERTO_JANELA','PERTO_PORTA','CENTRO') NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `status` enum('ATIVA','MANUTENCAO') NOT NULL DEFAULT 'ATIVA',
  `observacoes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `cama`
--

INSERT INTO `cama` (`id`, `nome_quarto`, `tipo`, `posicao`, `valor`, `status`, `observacoes`) VALUES
('Quarto 3-01', 'Quarto 3', 'BELICHE_SUPERIOR', 'CENTRO', 32.00, 'ATIVA', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `id` int(11) NOT NULL,
  `id_reserva` int(11) NOT NULL,
  `forma_pagamento` enum('CARTAO_CREDITO','PIX','CHEGADA') NOT NULL,
  `parcelas` int(11) NOT NULL DEFAULT 1,
  `valor_total` decimal(10,2) NOT NULL,
  `ultimos_digitos` varchar(4) DEFAULT NULL,
  `nome_titular` varchar(120) DEFAULT NULL,
  `codigo_transacao` varchar(60) DEFAULT NULL,
  `status` enum('PENDENTE','APROVADO','RECUSADO','ESTORNADO','CANCELADO') NOT NULL,
  `data_pagamento` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pagamento`
--

INSERT INTO `pagamento` (`id`, `id_reserva`, `forma_pagamento`, `parcelas`, `valor_total`, `ultimos_digitos`, `nome_titular`, `codigo_transacao`, `status`, `data_pagamento`) VALUES
(1, 1, 'PIX', 1, 32.00, NULL, NULL, 'PIX_9D171B84CF36', 'APROVADO', '2026-12-05 14:41:26');

-- --------------------------------------------------------

--
-- Estrutura para tabela `quarto`
--

CREATE TABLE `quarto` (
  `nome` varchar(50) NOT NULL,
  `capacidade` int(11) NOT NULL CHECK (`capacidade` in (4,8,12)),
  `tem_banheiro` tinyint(1) NOT NULL,
  `incidencia_sol` enum('MANHA','TARDE','SEM_SOL') NOT NULL,
  `descricao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `quarto`
--

INSERT INTO `quarto` (`nome`, `capacidade`, `tem_banheiro`, `incidencia_sol`, `descricao`) VALUES
('Pé na aareia', 8, 0, 'TARDE', 'Janela para o jardim da casa'),
('Quarto 3', 12, 1, 'SEM_SOL', 'Quarto grande com banheiro');

-- --------------------------------------------------------

--
-- Estrutura para tabela `reserva`
--

CREATE TABLE `reserva` (
  `id` int(11) NOT NULL,
  `codigo_pedido` varchar(30) NOT NULL,
  `id_cama` varchar(60) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_inicio` datetime NOT NULL,
  `data_fim` datetime NOT NULL,
  `qtd_dias` int(11) NOT NULL,
  `status_reserva` enum('CONFIRMADA','CANCELADA') NOT NULL DEFAULT 'CONFIRMADA',
  `status_pagamento` enum('PENDENTE','PAGO','ESTORNADO') NOT NULL DEFAULT 'PENDENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `reserva`
--

INSERT INTO `reserva` (`id`, `codigo_pedido`, `id_cama`, `id_usuario`, `data_inicio`, `data_fim`, `qtd_dias`, `status_reserva`, `status_pagamento`) VALUES
(1, 'P2612051141260D03', 'Quarto 3-01', 2, '2026-12-07 12:00:00', '2026-12-08 12:00:00', 1, 'CONFIRMADA', 'PAGO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('CLIENTE','ADMIN') NOT NULL DEFAULT 'CLIENTE',
  `tipo_documento` enum('CPF','PASSAPORTE') DEFAULT NULL,
  `numero_documento` varchar(30) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id`, `nome`, `email`, `senha`, `perfil`, `tipo_documento`, `numero_documento`, `telefone`) VALUES
(2, 'Jorge Alves', 'jorge.25204708360020@faeterj-rio.edu.br', '$2y$10$YjDaLhBXlOYpbEfxNk10GezBqepqBO6AkF3ym2HGSTjQKky/UGQSe', 'ADMIN', NULL, NULL, '21966754078');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cama`
--
ALTER TABLE `cama`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cama_quarto` (`nome_quarto`);

--
-- Índices de tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pagamento_reserva` (`id_reserva`);

--
-- Índices de tabela `quarto`
--
ALTER TABLE `quarto`
  ADD PRIMARY KEY (`nome`);

--
-- Índices de tabela `reserva`
--
ALTER TABLE `reserva`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reserva_cama` (`id_cama`),
  ADD KEY `fk_reserva_usuario` (`id_usuario`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `numero_documento` (`numero_documento`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `reserva`
--
ALTER TABLE `reserva`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `cama`
--
ALTER TABLE `cama`
  ADD CONSTRAINT `fk_cama_quarto` FOREIGN KEY (`nome_quarto`) REFERENCES `quarto` (`nome`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `fk_pagamento_reserva` FOREIGN KEY (`id_reserva`) REFERENCES `reserva` (`id`);

--
-- Restrições para tabelas `reserva`
--
ALTER TABLE `reserva`
  ADD CONSTRAINT `fk_reserva_cama` FOREIGN KEY (`id_cama`) REFERENCES `cama` (`id`),
  ADD CONSTRAINT `fk_reserva_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
