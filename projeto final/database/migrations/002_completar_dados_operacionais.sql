-- Migração 002: campos adicionais e procedure transacional da aplicação.
-- Executar uma única vez, depois de 001_criar_tbl_usuarios.sql. Faça backup antes.
USE db_farmacia_solidaria;
ALTER TABLE tbl_pacientes
 ADD COLUMN data_nascimento DATE NULL AFTER telefone,
 ADD COLUMN email VARCHAR(150) NULL AFTER data_nascimento,
 ADD COLUMN cartao_sus VARCHAR(30) NULL AFTER email,
 ADD COLUMN endereco VARCHAR(255) NULL AFTER cartao_sus;
ALTER TABLE tbl_planilha_doacoes
 ADD COLUMN data_recebimento DATE NULL AFTER data_validade,
 ADD COLUMN doador VARCHAR(150) NULL AFTER data_recebimento,
 ADD COLUMN responsavel VARCHAR(100) NULL AFTER doador,
 ADD COLUMN observacoes TEXT NULL AFTER responsavel;
ALTER TABLE tbl_dispensacoes
 ADD COLUMN numero_receita VARCHAR(60) NULL AFTER data_hora,
 ADD COLUMN profissional_responsavel VARCHAR(100) NULL AFTER numero_receita,
 ADD COLUMN observacoes TEXT NULL AFTER profissional_responsavel;
DROP PROCEDURE IF EXISTS sp_dispensar_completa;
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
