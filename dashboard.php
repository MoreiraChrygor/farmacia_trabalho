<?php
require_once 'Conexao.php';
require_once 'funcoes.php';

function contar($sql) {
    global $pdo;
    return $pdo->query($sql)->fetchColumn();
}

$itens = contar("SELECT COUNT(*) FROM tbl_medicamentos");
$semEstoque = contar("SELECT COUNT(*) FROM tbl_medicamentos
                      WHERE id NOT IN (SELECT id_medicamento FROM vw_estoque_apto_entrega)");
$doacoes = '--'; // o banco não guarda a data de recebimento das doações

$lotes = $pdo->query(
    "SELECT m.principio_ativo, m.dosagem, l.codigo_lote, l.data_validade, l.quantidade_atual
     FROM tbl_lotes l
     JOIN tbl_medicamentos m ON m.id = l.id_medicamento
     ORDER BY l.data_validade"
)->fetchAll();

$alertas = [];
$vencendo = 0;
foreach ($lotes as $lote) {
    $lote['situacao'] = statusValidade($lote['data_validade'], (int) $lote['quantidade_atual']);

    if ((int) $lote['quantidade_atual'] > 0 && $lote['situacao'] === 'Vence em breve') {
        $vencendo++;
    }

    if ($lote['situacao'] === 'Sem estoque'
        || $lote['situacao'] === 'Vencido'
        || $lote['situacao'] === 'Vence em breve') {
        $alertas[] = $lote;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Farmácia • Dashboard</title>
<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet" href="css/theme.css">
</head>
<body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php" aria-current="page">Dashboard</a><a href="doacoes.php">Doações</a><a href="dispensacao.php">Dispensação</a><a href="estoque.php">Estoque</a><a href="pacientes.php">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button></header>
<main>
<h1>Visão geral</h1><p class="muted">Acompanhe os indicadores e situações que exigem atenção.</p>
<div class="cards">
<article class="card"><small>Itens cadastrados</small><b><?= $itens ?></b><span class="pill">Estoque geral</span></article>
<article class="card"><small>Lotes próximos do vencimento</small><b><?= $vencendo ?></b><span class="pill alert">Até 30 dias</span></article>
<article class="card"><small>Itens sem estoque</small><b><?= $semEstoque ?></b><span class="pill danger">Reposição necessária</span></article>
<article class="card"><small>Doações recebidas no mês</small><b><?= $doacoes ?></b><span class="pill">Lotes registrados</span></article>
</div>
<section><h2>Alertas de estoque</h2><table><thead><tr><th>Medicamento</th><th>Lote</th><th>Validade</th><th>Quantidade</th><th>Situação</th></tr></thead><tbody>
<?php foreach ($alertas as $a): ?>
<tr><td><?= e($a['principio_ativo'] . ' ' . $a['dosagem']) ?></td><td><?= e($a['codigo_lote']) ?></td><td><?= date('d/m/Y', strtotime($a['data_validade'])) ?></td><td><?= e($a['quantidade_atual']) ?></td><td><span class="pill <?= $a['situacao'] == 'Vence em breve' ? 'alert' : 'danger' ?>"><?= e($a['situacao']) ?></span></td></tr>
<?php endforeach; ?>
<?php if (!$alertas): ?><tr><td colspan="5">Nenhum alerta de estoque no momento.</td></tr><?php endif; ?>
</tbody></table></section>
</main>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/alerts.js"></script>
<script src="js/theme.js"></script>
</body>
</html>
