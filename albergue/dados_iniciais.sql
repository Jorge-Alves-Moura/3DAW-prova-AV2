USE albergue_sralmeida;

-- Administrador inicial: e-mail admin@albergue.com / senha admin123 (troque depois)
INSERT INTO usuario (nome, email, senha, perfil, tipo_documento, numero_documento, telefone)
VALUES ('Sr. Almeida', 'admin@albergue.com', '$2y$12$Kxunhns2RP9is9KpjtgAEOpxaBygmmEdExfYQU576okikomZLIWPG', 'ADMIN', NULL, NULL, NULL);

INSERT INTO quarto (nome, capacidade, tem_banheiro, incidencia_sol, descricao) VALUES
 ('Quarto 1', 4,  1, 'MANHA',   'Quarto pequeno com banheiro'),
 ('Quarto 2', 8,  0, 'TARDE',   'Quarto médio, banheiro no corredor'),
 ('Quarto 3', 12, 1, 'SEM_SOL', 'Quarto grande com banheiro');

INSERT INTO cama (id, nome_quarto, tipo, posicao, valor, status, observacoes) VALUES
 ('Quarto 1-01', 'Quarto 1', 'BELICHE_INFERIOR', 'PERTO_PORTA',  45.00, 'ATIVA', 'Perto da porta'),
 ('Quarto 1-02', 'Quarto 1', 'BELICHE_SUPERIOR', 'PERTO_PORTA',  42.00, 'ATIVA', 'Perto da porta'),
 ('Quarto 1-03', 'Quarto 1', 'BELICHE_INFERIOR', 'PERTO_JANELA', 48.00, 'ATIVA', 'Ao lado da janela'),
 ('Quarto 1-04', 'Quarto 1', 'BELICHE_SUPERIOR', 'PERTO_JANELA', 45.00, 'ATIVA', 'Ao lado da janela'),
 ('Quarto 2-01', 'Quarto 2', 'SOLTEIRO',         'PERTO_JANELA', 40.00, 'ATIVA', NULL),
 ('Quarto 2-02', 'Quarto 2', 'BELICHE_INFERIOR', 'CENTRO',       35.00, 'ATIVA', NULL),
 ('Quarto 3-01', 'Quarto 3', 'BELICHE_SUPERIOR', 'CENTRO',       32.00, 'ATIVA', NULL);
