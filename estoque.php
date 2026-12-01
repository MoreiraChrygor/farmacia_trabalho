<?php
require_once 'Conexao.php';
require_once 'funcoes.php';

$situacao = $_GET['situacao'] ?? '';
$principio = trim((string) ($_GET['principio'] ?? ''));
$dosagem = trim((string) ($_GET['dosagem'] ?? ''));
$lote = trim((string) ($_GET['lote'] ?? ''));
$classes = ['Disponível' => 'status', 'Vence em breve' => 'status soon',
            'Sem estoque' => 'status empty', 'Vencido' => 'status empty'];

$consulta = $pdo->query(
    "SELECT m.principio_ativo, m.dosagem, l.codigo_lote, l.quantidade_atual, l.data_validade
     FROM tbl_lotes l
     JOIN tbl_medicamentos m ON m.id = l.id_medicamento
     ORDER BY m.principio_ativo, l.data_validade"
);

$itens = [];
foreach ($consulta->fetchAll() as $item) {
    $item['situacao'] = statusValidade($item['data_validade'], (int) $item['quantidade_atual']);

    if ($principio !== '' && stripos($item['principio_ativo'], $principio) === false) {
        continue;
    }
    if ($dosagem !== '' && stripos($item['dosagem'], $dosagem) === false) {
        continue;
    }
    if ($lote !== '' && stripos($item['codigo_lote'], $lote) === false) {
        continue;
    }
    if ($situacao !== '' && $item['situacao'] !== $situacao) {
        continue;
    }

    $itens[] = $item;
}
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Farmácia • Consulta de estoque</title>
<link rel="stylesheet" href="css/estoque.css">
<link rel="stylesheet" href="css/theme.css"></head><body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php">Dashboard</a><a href="doacoes.php">Doações</a><a href="dispensacao.php">Dispensação</a><a href="estoque.php" aria-current="page">Estoque</a><a href="pacientes.php">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button></header>
<main><h1>Consulta de estoque</h1><p class="muted">Pesquise medicamentos e consulte saldo, lote, validade e situação.</p>
<section class="panel"><form class="filters">
<div><label for="principio">Princípio ativo / medicamento</label><input id="principio" name="principio" placeholder="Ex.: Dipirona" value="<?= e($principio) ?>"></div>
<div><label for="dosagem">Dosagem</label><input id="dosagem" name="dosagem" placeholder="Ex.: 500 mg" value="<?= e($dosagem) ?>"></div>
<div><label for="lote">Lote</label><input id="lote" name="lote" placeholder="Número do lote" value="<?= e($lote) ?>"></div>
<div><label for="situacao">Situação</label><select id="situacao" name="situacao"><option value="">Todas</option><option <?= $situacao == 'Disponível' ? 'selected' : '' ?>>Disponível</option><option <?= $situacao == 'Vence em breve' ? 'selected' : '' ?>>Vence em breve</option><option <?= $situacao == 'Sem estoque' ? 'selected' : '' ?>>Sem estoque</option><option <?= $situacao == 'Vencido' ? 'selected' : '' ?>>Vencido</option></select></div>
<div><button type="submit">Consultar</button></div>
</form></section>
<section class="panel"><h2>Medicamentos cadastrados</h2><p class="muted">Resultados carregados do banco de dados.</p><div class="table-wrap"><table><thead><tr><th>Medicamento</th><th>Dosagem</th><th>Lote</th><th>Quantidade</th><th>Validade</th><th>Status</th></tr></thead><tbody>
<?php foreach ($itens as $i): ?>
<tr><td><?= e($i['principio_ativo']) ?></td><td><?= e($i['dosagem']) ?></td><td><?= e($i['codigo_lote']) ?></td><td><?= e($i['quantidade_atual']) ?></td><td><?= date('d/m/Y', strtotime($i['data_validade'])) ?></td><td><span class="<?= $classes[$i['situacao']] ?>"><?= e($i['situacao']) ?></span></td></tr>
<?php endforeach; ?>
<?php if (!$itens): ?><tr><td colspan="6">Nenhum medicamento encontrado.</td></tr><?php endif; ?>
</tbody></table></div></section></main><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/alerts.js"></script>
<script src="js/theme.js"></script>
</body></html>
