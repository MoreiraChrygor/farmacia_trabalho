-- ------------------------------------------------------------
-- 1. MODELO FÍSICO (DDL)
-- ------------------------------------------------------------
DROP DATABASE IF EXISTS db_farmacia_solidaria;
CREATE DATABASE db_farmacia_solidaria
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_farmacia_solidaria;

-- ------------------------------------------------------------
-- 1.1. USUÁRIOS DO SISTEMA
-- ------------------------------------------------------------
CREATE TABLE tbl_usuarios (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(100) NOT NULL,
  usuario     VARCHAR(60)  NOT NULL UNIQUE,
  senha_hash  VARCHAR(255) NOT NULL,
  perfil      ENUM('administrador', 'cliente') NOT NULL DEFAULT 'cliente',
  ativo       BOOLEAN NOT NULL DEFAULT TRUE,
  criado_em   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tbl_pacientes (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  cpf       CHAR(11)     NOT NULL UNIQUE,
  nome      VARCHAR(100) NOT NULL,
  telefone  VARCHAR(15),
  data_nascimento DATE NULL,
  email VARCHAR(150) NULL,
  cartao_sus VARCHAR(30) NULL,
  endereco VARCHAR(255) NULL
);

CREATE TABLE tbl_medicamentos (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  principio_ativo  VARCHAR(100) NOT NULL,
  dosagem          VARCHAR(30)  NOT NULL,
  controlado       BOOLEAN      NOT NULL DEFAULT FALSE,
  UNIQUE (principio_ativo, dosagem)
);

CREATE TABLE tbl_lotes (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  codigo_lote       VARCHAR(30) NOT NULL UNIQUE,
  id_medicamento    INT         NOT NULL,
  quantidade_atual  INT         NOT NULL DEFAULT 0,
  data_validade     DATE        NOT NULL,
  CONSTRAINT chk_qtd_lote CHECK (quantidade_atual >= 0),
  CONSTRAINT fk_lote_medicamento
    FOREIGN KEY (id_medicamento) REFERENCES tbl_medicamentos(id)
);

CREATE TABLE tbl_dispensacoes (
  id                   INT AUTO_INCREMENT PRIMARY KEY,
  id_paciente          INT      NOT NULL,
  id_lote              INT      NOT NULL,
  quantidade_retirada  INT      NOT NULL,
  data_hora            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  numero_receita VARCHAR(60) NULL,
  profissional_responsavel VARCHAR(100) NULL,
  observacoes TEXT NULL,
  CONSTRAINT chk_qtd_retirada CHECK (quantidade_retirada > 0),
  CONSTRAINT fk_disp_paciente FOREIGN KEY (id_paciente) REFERENCES tbl_pacientes(id),
  CONSTRAINT fk_disp_lote     FOREIGN KEY (id_lote)     REFERENCES tbl_lotes(id)
);

-- ------------------------------------------------------------
-- 2. ÍNDICES
-- ------------------------------------------------------------
CREATE INDEX idx_principio_ativo ON tbl_medicamentos(principio_ativo);
CREATE INDEX idx_data_validade   ON tbl_lotes(data_validade);

-- ------------------------------------------------------------
-- 3. NORMALIZAÇÃO NA PRÁTICA
--    Tabela "planilha" = dados como a farmácia anota hoje
--    (tudo junto, com repetição). Será migrada para as
--    tabelas normalizadas (3FN) usando SELECT DISTINCT.
-- ------------------------------------------------------------
CREATE TABLE tbl_planilha_doacoes (
  linha            INT AUTO_INCREMENT PRIMARY KEY,
  codigo_lote      VARCHAR(30),
  principio_ativo  VARCHAR(100),
  dosagem          VARCHAR(30),
  controlado       BOOLEAN,
  quantidade       INT,
  data_validade    DATE,
  data_recebimento DATE NULL,
  doador VARCHAR(150) NULL,
  responsavel VARCHAR(100) NULL,
  observacoes TEXT NULL
);

-- Datas relativas a hoje, para a demonstração funcionar a qualquer momento
INSERT INTO tbl_planilha_doacoes
  (codigo_lote, principio_ativo, dosagem, controlado, quantidade, data_validade) VALUES
  ('L-1001', 'Paracetamol', '500 mg', FALSE, 100, DATE_ADD(CURDATE(), INTERVAL 180 DAY)),
  ('L-1002', 'Dipirona',    '500 mg', FALSE,  50, DATE_ADD(CURDATE(), INTERVAL 20 DAY)),   -- vence em breve
  ('L-1003', 'Amoxicilina', '500 mg', FALSE,  30, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
  ('L-1004', 'Ibuprofeno',  '400 mg', FALSE,  40, DATE_ADD(CURDATE(), INTERVAL 200 DAY)),
  ('L-1005', 'Clonazepam',  '2 mg',   TRUE,   20, DATE_ADD(CURDATE(), INTERVAL 120 DAY)),
  ('L-1006', 'Losartana',   '50 mg',  FALSE,  60, DATE_SUB(CURDATE(), INTERVAL 15 DAY)),   -- vencido
  ('L-1001', 'Paracetamol', '500 mg', FALSE,  50, DATE_ADD(CURDATE(), INTERVAL 180 DAY)),  -- mesmo lote chegou de novo
  ('L-1008', 'Dipirona',    '500 mg', FALSE,  25, DATE_ADD(CURDATE(), INTERVAL 300 DAY));  -- mesmo remédio, outro lote

-- ------------------------------------------------------------
-- 4. MIGRAÇÃO SEM PERDER DADOS (SELECT DISTINCT + JOIN + UPSERT)
-- ------------------------------------------------------------
-- 4.1 Catálogo: cada medicamento entra uma única vez
INSERT INTO tbl_medicamentos (principio_ativo, dosagem, controlado)
SELECT DISTINCT principio_ativo, dosagem, controlado
FROM tbl_planilha_doacoes;

-- 4.2 Lotes: JOIN descobre o id_medicamento; lote repetido é SOMADO (Merge/Upsert)
INSERT INTO tbl_lotes (codigo_lote, id_medicamento, quantidade_atual, data_validade)
SELECT p.codigo_lote, m.id, p.quantidade, p.data_validade
FROM tbl_planilha_doacoes p
INNER JOIN tbl_medicamentos m
        ON m.principio_ativo = p.principio_ativo
       AND m.dosagem         = p.dosagem
ON DUPLICATE KEY UPDATE quantidade_atual = quantidade_atual + VALUES(quantidade_atual);

-- ------------------------------------------------------------
-- 5. INSERÇÃO DE DADOS (pacientes)
-- ------------------------------------------------------------
INSERT INTO tbl_pacientes (cpf, nome, telefone) VALUES
  ('11111111111', 'Maria da Silva',   '11988880001'),
  ('22222222222', 'João Pereira',     '11988880002'),
  ('33333333333', 'Ana Souza',        '11988880003');

-- ------------------------------------------------------------
-- 6. STORED FUNCTION: fn_status_validade
--    (usa CURDATE(), que muda todo dia -> NOT DETERMINISTIC)
-- ------------------------------------------------------------
DELIMITER //
CREATE FUNCTION fn_status_validade(p_data_validade DATE)
RETURNS VARCHAR(30)
NOT DETERMINISTIC
NO SQL
BEGIN
  DECLARE v_status VARCHAR(30);

  IF p_data_validade < CURDATE() THEN
    SET v_status = 'Vencido';
  ELSEIF p_data_validade <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN
    SET v_status = 'Alerta - Vence em breve';
  ELSE
    SET v_status = 'Válido';
  END IF;

  RETURN v_status;
END //
DELIMITER ;

-- ------------------------------------------------------------
-- 7. TRIGGER: baixa automática do estoque
-- ------------------------------------------------------------
DELIMITER //
CREATE TRIGGER trg_dispensacao_baixa_estoque
AFTER INSERT ON tbl_dispensacoes
FOR EACH ROW
BEGIN
  UPDATE tbl_lotes
     SET quantidade_atual = quantidade_atual - NEW.quantidade_retirada
   WHERE id = NEW.id_lote;
END //
DELIMITER ;

-- ------------------------------------------------------------
-- 8. PROCEDURE DE DISPENSAÇÃO (HANDLER + SIGNAL)
-- ------------------------------------------------------------
DELIMITER //
CREATE PROCEDURE sp_dispensar(
  IN p_id_paciente INT,
  IN p_id_lote     INT,
  IN p_quantidade  INT
)
BEGIN
  DECLARE v_qtd_atual INT;
  DECLARE v_validade  DATE;

  -- Lote inexistente (SELECT ... INTO não encontrou linha)
  DECLARE EXIT HANDLER FOR NOT FOUND
  BEGIN
    ROLLBACK;
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Lote não encontrado.';
  END;

  -- Qualquer erro (inclusive os SIGNAL abaixo): desfaz tudo e repassa o erro
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;

  SELECT quantidade_atual, data_validade
    INTO v_qtd_atual, v_validade
    FROM tbl_lotes
   WHERE id = p_id_lote
   FOR UPDATE;

  IF p_quantidade <= 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A quantidade deve ser maior que zero.';
  END IF;

  IF v_validade < CURDATE() THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Saída bloqueada: lote vencido.';
  END IF;

  IF p_quantidade > v_qtd_atual THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Saída bloqueada: quantidade maior que o estoque do lote.';
  END IF;

  -- O trigger subtrai do estoque automaticamente
  INSERT INTO tbl_dispensacoes (id_paciente, id_lote, quantidade_retirada)
  VALUES (p_id_paciente, p_id_lote, p_quantidade);

  COMMIT;
END //
DELIMITER ;

-- Procedure utilizada pelo PHP. INSERT, trigger e metadados ficam na mesma transação.
DELIMITER //
CREATE PROCEDURE sp_dispensar_completa(
 IN p_id_paciente INT, IN p_id_lote INT, IN p_quantidade INT,
 IN p_data DATE, IN p_numero_receita VARCHAR(60),
 IN p_profissional VARCHAR(100), IN p_observacoes TEXT
)
BEGIN
 DECLARE v_qtd_atual INT;
 DECLARE v_validade DATE;
 DECLARE EXIT HANDLER FOR NOT FOUND
 BEGIN ROLLBACK; SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lote não encontrado.'; END;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION
 BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT quantidade_atual,data_validade INTO v_qtd_atual,v_validade
 FROM tbl_lotes WHERE id=p_id_lote FOR UPDATE;
 IF p_quantidade<=0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='A quantidade deve ser maior que zero.'; END IF;
 IF p_data IS NULL OR p_data>CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Data da dispensação inválida.'; END IF;
 IF p_numero_receita IS NULL OR TRIM(p_numero_receita)='' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Informe o número da receita.'; END IF;
 IF p_profissional IS NULL OR TRIM(p_profissional)='' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Informe o profissional responsável.'; END IF;
 IF v_validade<CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Saída bloqueada: lote vencido.'; END IF;
 IF p_quantidade>v_qtd_atual THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Saída bloqueada: quantidade maior que o estoque do lote.'; END IF;
 INSERT INTO tbl_dispensacoes
  (id_paciente,id_lote,quantidade_retirada,data_hora,numero_receita,profissional_responsavel,observacoes)
 VALUES
  (p_id_paciente,p_id_lote,p_quantidade,TIMESTAMP(p_data,CURRENT_TIME()),p_numero_receita,p_profissional,p_observacoes);
 COMMIT;
END //
DELIMITER ;

-- ------------------------------------------------------------
-- 9. VIEW CONTROLADA
-- ------------------------------------------------------------
CREATE VIEW vw_estoque_apto_entrega AS
SELECT id, codigo_lote, id_medicamento, quantidade_atual, data_validade
FROM tbl_lotes
WHERE quantidade_atual > 0
  AND data_validade >= CURDATE()
WITH CHECK OPTION;

-- ============================================================
-- 10. TESTES E CONSULTAS
-- ============================================================

-- 11.1 Dispensações válidas (o trigger baixa o estoque)
SET @lote_para   := (SELECT id FROM tbl_lotes WHERE codigo_lote = 'L-1001');
SET @lote_ibupro := (SELECT id FROM tbl_lotes WHERE codigo_lote = 'L-1004');

CALL sp_dispensar(1, @lote_para, 10);     -- Paracetamol: 150 -> 140
CALL sp_dispensar(2, @lote_ibupro, 40);   -- Ibuprofeno: 40 -> 0 (estoque zerado)

-- 11.2 Testes de erro (rode um por vez; cada um deve mostrar a mensagem do SIGNAL)
-- SET @lote_venc := (SELECT id FROM tbl_lotes WHERE codigo_lote = 'L-1006');
-- CALL sp_dispensar(1, @lote_venc, 5);      -- Saída bloqueada: lote vencido.
-- CALL sp_dispensar(1, @lote_para, 9999);   -- Saída bloqueada: quantidade maior que o estoque.
-- CALL sp_dispensar(1, 9999, 1);            -- Lote não encontrado.

-- 11.3 Upsert da tela de doações (RF01): lote existente SOMA, lote novo é CRIADO
INSERT INTO tbl_lotes (codigo_lote, id_medicamento, quantidade_atual, data_validade)
VALUES ('L-1001', (SELECT id FROM tbl_medicamentos WHERE principio_ativo = 'Paracetamol' AND dosagem = '500 mg'),
        20, DATE_ADD(CURDATE(), INTERVAL 180 DAY))
ON DUPLICATE KEY UPDATE quantidade_atual = quantidade_atual + VALUES(quantidade_atual);   -- 140 -> 160

-- 11.4 Consulta simples: lotes com o status da Stored Function
SELECT codigo_lote, quantidade_atual, data_validade,
       fn_status_validade(data_validade) AS situacao
FROM tbl_lotes
ORDER BY data_validade;

-- 11.5 Consulta com JOIN: estoque completo
SELECT UPPER(m.principio_ativo) AS principio_ativo, m.dosagem, l.codigo_lote,
       l.quantidade_atual, l.data_validade,
       fn_status_validade(l.data_validade) AS situacao
FROM tbl_lotes l
INNER JOIN tbl_medicamentos m ON m.id = l.id_medicamento
ORDER BY l.data_validade;

-- 11.6 Consulta agregada: total apto por princípio ativo (UPPER + SUM + CURDATE)
SELECT UPPER(m.principio_ativo) AS principio_ativo,
       m.dosagem,
       SUM(l.quantidade_atual)  AS total_em_estoque
FROM tbl_medicamentos m
INNER JOIN tbl_lotes l ON l.id_medicamento = m.id
WHERE l.data_validade >= CURDATE()
GROUP BY m.id, m.principio_ativo, m.dosagem
ORDER BY total_em_estoque DESC;

-- 11.7 DASHBOARD RF03 - a) vencem em até 30 dias
SELECT UPPER(m.principio_ativo) AS medicamento, l.codigo_lote, l.quantidade_atual,
       l.data_validade, DATEDIFF(l.data_validade, CURDATE()) AS dias_restantes
FROM tbl_lotes l
INNER JOIN tbl_medicamentos m ON m.id = l.id_medicamento
WHERE l.data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
  AND l.quantidade_atual > 0
ORDER BY l.data_validade;

-- 11.8 DASHBOARD RF03 - b) estoque zerado (nenhuma unidade apta para entrega)
SELECT UPPER(m.principio_ativo) AS medicamento, m.dosagem,
       COALESCE(SUM(CASE WHEN l.data_validade >= CURDATE() THEN l.quantidade_atual END), 0) AS total_apto
FROM tbl_medicamentos m
LEFT JOIN tbl_lotes l ON l.id_medicamento = m.id
GROUP BY m.id, m.principio_ativo, m.dosagem
HAVING total_apto = 0;

-- 11.9 Histórico de dispensações (JOIN em 4 tabelas)
SELECT d.data_hora, p.nome AS paciente, UPPER(m.principio_ativo) AS medicamento,
       l.codigo_lote, d.quantidade_retirada
FROM tbl_dispensacoes d
INNER JOIN tbl_pacientes    p ON p.id = d.id_paciente
INNER JOIN tbl_lotes        l ON l.id = d.id_lote
INNER JOIN tbl_medicamentos m ON m.id = l.id_medicamento
ORDER BY d.data_hora DESC;

-- 11.10 O que o voluntário enxerga (vencido e zerado não aparecem)
SELECT * FROM vw_estoque_apto_entrega;
