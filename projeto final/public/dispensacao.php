<?php
require_once __DIR__ . '/../app/config/Auth.php';
exigirLogin();
exigirCsrf();
require __DIR__ . '/../app/config/Conexao.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        foreach (['paciente', 'medicamento', 'quantidade', 'data', 'receita', 'responsavel'] as $campo) {
            if (v($campo) == '') throw new Exception('Preencha todos os campos obrigatórios.');
        }
        if (v('data') > date('Y-m-d')) throw new Exception('A data não pode ser futura.');

        $chamada = $pdo->prepare("CALL sp_dispensar_completa(?, ?, ?, ?, ?, ?, ?)");
        $chamada->execute([(int)v('paciente'), (int)v('medicamento'), (int)v('quantidade'),
                           v('data'), v('receita'), v('responsavel'), v('observacoes')]);
        $chamada->closeCursor();

        header('Location: dispensacao.php?ok=1');
        exit;
    } catch (Exception $ex) {
        $erro = mensagem($ex);
    }
}

$pacientes = $pdo->query("SELECT id, nome FROM tbl_pacientes ORDER BY nome")->fetchAll();
$lotes = $pdo->query(
    "SELECT v.id, v.codigo_lote, v.quantidade_atual, m.principio_ativo, m.dosagem
     FROM vw_estoque_apto_entrega v
     JOIN tbl_medicamentos m ON m.id = v.id_medicamento
     ORDER BY m.principio_ativo, v.data_validade"
)->fetchAll();
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Farmácia • Dispensação</title>
<link rel="stylesheet" href="../assets/css/dispensacao.css">
<link rel="stylesheet" href="../assets/css/theme.css"></head><body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php">Dashboard</a><a href="doacoes.php">Doações</a><a href="dispensacao.php" aria-current="page">Dispensação</a><a href="estoque.php">Estoque</a><a href="pacientes.php">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button><form method="post" action="logout.php" style="display:inline"><?= campoCsrf() ?><button type="submit">Sair</button></form></header>
<main><h1>Dispensar medicamento</h1><p>Registre a saída de medicamento vinculada ao paciente e à receita.</p>
<?= aviso($erro) ?>
<section class="panel"><form method="post"><?= campoCsrf() ?>
<div class="grid">
<div class="field"><label for="paciente">Paciente</label><select id="paciente" name="paciente" required><option value="">Selecione um paciente cadastrado</option><?php foreach ($pacientes as $p): ?><option value="<?= $p['id'] ?>" <?= v('paciente') == $p['id'] ? 'selected' : '' ?>><?= e($p['nome']) ?> • <?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="receita">Número da receita</label><input id="receita" name="receita" required placeholder="Informe o número da receita" value="<?= e(v('receita')) ?>"></div>
<div class="field"><label for="medicamento">Medicamento disponível</label><select id="medicamento" name="medicamento" required><option value="">Selecione medicamento apto</option><?php foreach ($lotes as $l): ?><option value="<?= $l['id'] ?>" <?= v('medicamento') == $l['id'] ? 'selected' : '' ?>><?= e("{$l['principio_ativo']} {$l['dosagem']} • Lote {$l['codigo_lote']} • {$l['quantidade_atual']} un.") ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="quantidade">Quantidade a dispensar</label><input id="quantidade" name="quantidade" type="number" min="1" step="1" required placeholder="Quantidade em unidades" value="<?= e(v('quantidade')) ?>"></div>
<div class="field"><label for="data">Data da dispensação</label><input id="data" name="data" type="date" required value="<?= e(v('data')) ?>"></div>
<div class="field"><label for="responsavel">Profissional responsável</label><input id="responsavel" name="responsavel" required placeholder="Nome completo" value="<?= e(v('responsavel')) ?>"></div>
</div>
<div class="field"><label for="observacoes">Observações</label><textarea id="observacoes" name="observacoes" rows="3" placeholder="Observações (opcional)"><?= e(v('observacoes')) ?></textarea></div>
<div class="notice warning" role="alert">A dispensação deve ser bloqueada se a receita ou paciente não estiverem informados, a quantidade for inválida ou superior ao saldo, ou se o lote estiver vencido ou sem estoque. A lista deve apresentar somente lotes aptos.</div>
<div class="actions"><button class="secondary" type="reset">Limpar</button><button class="primary" type="submit">Confirmar dispensação</button></div>
</form></section></main><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alerts.js"></script>
<script src="../assets/js/theme.js"></script>
</body></html>
