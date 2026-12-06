<?php
require_once __DIR__ . '/../app/config/Auth.php';
exigirLogin();
exigirCsrf();
require __DIR__ . '/../app/config/Conexao.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        foreach (['modo', 'medicamento', 'dosagem', 'lote', 'validade', 'recebimento', 'doador', 'responsavel'] as $campo) {
            if (v($campo) == '') throw new Exception('Preencha todos os campos obrigatórios.');
        }
        $quantidade = (int) v('quantidade');
        if ($quantidade <= 0) throw new Exception('A quantidade deve ser maior que zero.');
        if (v('validade') < date('Y-m-d')) throw new Exception('Não é permitido receber medicamento vencido.');
        if (v('recebimento') > date('Y-m-d')) throw new Exception('A data de recebimento não pode ser futura.');

        $pdo->beginTransaction();

        if (v('modo') == 'novo') {
            // Cadastra o medicamento (ou reaproveita o existente) e cria o lote
            $pdo->prepare("INSERT INTO tbl_medicamentos (principio_ativo, dosagem) VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)")
                ->execute([v('medicamento'), v('dosagem')]);
            $idMedicamento = $pdo->lastInsertId();

            $pdo->prepare("INSERT INTO tbl_lotes (codigo_lote, id_medicamento, quantidade_atual, data_validade)
                           VALUES (?, ?, ?, ?)")
                ->execute([v('lote'), $idMedicamento, $quantidade, v('validade')]);
            $idLote = $pdo->lastInsertId();
        } else {
            // Soma ao lote, conferindo medicamento, dosagem e validade
            $busca = $pdo->prepare("SELECT l.id FROM tbl_lotes l
                                    JOIN tbl_medicamentos m ON m.id = l.id_medicamento
                                    WHERE l.codigo_lote = ? AND m.principio_ativo = ?
                                    AND m.dosagem = ? AND l.data_validade = ?");
            $busca->execute([v('lote'), v('medicamento'), v('dosagem'), v('validade')]);
            $idLote = $busca->fetchColumn();
            if (!$idLote) throw new Exception('Lote não encontrado. Confira medicamento, dosagem, lote e validade.');

            $pdo->prepare("UPDATE tbl_lotes SET quantidade_atual = quantidade_atual + ? WHERE id = ?")
                ->execute([$quantidade, $idLote]);
        }

        // Registra a entrada na tabela de doações
        $pdo->prepare("INSERT INTO tbl_planilha_doacoes
                           (codigo_lote, principio_ativo, dosagem, controlado, quantidade, data_validade,
                            data_recebimento, doador, responsavel, observacoes)
                       SELECT l.codigo_lote, m.principio_ativo, m.dosagem, m.controlado, ?, l.data_validade,
                              ?, ?, ?, ?
                       FROM tbl_lotes l
                       JOIN tbl_medicamentos m ON m.id = l.id_medicamento
                       WHERE l.id = ?")
            ->execute([$quantidade, v('recebimento'), v('doador'), v('responsavel'), v('observacoes'), $idLote]);

        $pdo->commit();
        header('Location: doacoes.php?ok=1');
        exit;
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erro = mensagem($ex);
    }
}
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Farmácia • Registrar doação</title>
<link rel="stylesheet" href="../assets/css/doacoes.css">
<link rel="stylesheet" href="../assets/css/theme.css"></head><body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php">Dashboard</a><a href="doacoes.php" aria-current="page">Doações</a><a href="dispensacao.php">Dispensação</a><a href="estoque.php">Estoque</a><a href="pacientes.php">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button><form method="post" action="logout.php" style="display:inline"><?= campoCsrf() ?><button type="submit">Sair</button></form></header>
<main><h1>Registrar doação</h1><p>Cadastre um novo lote recebido ou acrescente a quantidade a um lote já existente.</p>
<?= aviso($erro) ?>
<section class="panel"><form method="post"><?= campoCsrf() ?>
<div class="field"><label for="modo">Operação</label><select id="modo" name="modo" required><option value="">Selecione</option><option value="novo" <?= v('modo') == 'novo' ? 'selected' : '' ?>>Cadastrar novo lote</option><option value="existente" <?= v('modo') == 'existente' ? 'selected' : '' ?>>Adicionar quantidade a lote existente</option></select></div>
<div class="grid">
<div class="field"><label for="medicamento">Medicamento / princípio ativo</label><input id="medicamento" name="medicamento" required placeholder="Ex.: Amoxicilina" value="<?= e(v('medicamento')) ?>"></div>
<div class="field"><label for="dosagem">Dosagem / apresentação</label><input id="dosagem" name="dosagem" required placeholder="Ex.: 500 mg, cápsula" value="<?= e(v('dosagem')) ?>"></div>
<div class="field"><label for="lote">Número do lote</label><input id="lote" name="lote" required placeholder="Ex.: AMX-2408" value="<?= e(v('lote')) ?>"></div>
<div class="field"><label for="quantidade">Quantidade recebida</label><input id="quantidade" name="quantidade" type="number" min="1" step="1" required placeholder="Informe unidades" value="<?= e(v('quantidade')) ?>"></div>
<div class="field"><label for="validade">Data de validade</label><input id="validade" name="validade" type="date" required value="<?= e(v('validade')) ?>"></div>
<div class="field"><label for="recebimento">Data do recebimento</label><input id="recebimento" name="recebimento" type="date" required value="<?= e(v('recebimento')) ?>"></div>
<div class="field"><label for="doador">Doador / instituição</label><input id="doador" name="doador" required placeholder="Nome do doador" value="<?= e(v('doador')) ?>"></div>
<div class="field"><label for="responsavel">Responsável pelo registro</label><input id="responsavel" name="responsavel" required placeholder="Nome completo" value="<?= e(v('responsavel')) ?>"></div>
</div>
<div class="field"><label for="observacoes">Observações</label><textarea id="observacoes" name="observacoes" rows="3" placeholder="Informações adicionais (opcional)"><?= e(v('observacoes')) ?></textarea></div>
<div class="notice" role="note">Confira lote, validade e quantidade antes de registrar. Para lote existente, a quantidade será somada ao saldo atual.</div>
<div class="actions"><button class="secondary" type="reset">Limpar</button><button class="primary" type="submit">Registrar doação</button></div>
</form></section></main><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alerts.js"></script>
<script src="../assets/js/theme.js"></script>
</body></html>
