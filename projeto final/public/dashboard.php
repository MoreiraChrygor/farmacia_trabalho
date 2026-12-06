<?php
require_once __DIR__ . '/../app/config/Auth.php';
exigirLogin();
require __DIR__ . '/../app/config/Conexao.php';

function contar($sql) {
    global $pdo;
    return $pdo->query($sql)->fetchColumn();
}

$itens      = contar("SELECT COUNT(*) FROM tbl_medicamentos");
$vencendo   = contar("SELECT COUNT(*) FROM tbl_lotes WHERE quantidade_atual > 0
                      AND data_validade BETWEEN CURDATE() AND CURDATE() + INTERVAL 30 DAY");
$semEstoque = contar("SELECT COUNT(*) FROM tbl_medicamentos
                      WHERE id NOT IN (SELECT id_medicamento FROM vw_estoque_apto_entrega)");
$doacoes = $pdo->query("SELECT COUNT(*) FROM tbl_planilha_doacoes
    WHERE data_recebimento >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
      AND data_recebimento < DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 1 DAY)")->fetchColumn();

$alertas = $pdo->query(
    "SELECT m.principio_ativo, m.dosagem, l.codigo_lote, l.data_validade, l.quantidade_atual,
            CASE WHEN l.quantidade_atual = 0 THEN 'Sem estoque'
                 WHEN l.data_validade < CURDATE() THEN 'Vencido'
                 ELSE 'Vence em breve' END AS situacao
     FROM tbl_lotes l
     JOIN tbl_medicamentos m ON m.id = l.id_medicamento
     WHERE l.quantidade_atual = 0 OR l.data_validade <= CURDATE() + INTERVAL 30 DAY
     ORDER BY l.data_validade"
)->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Farmácia • Dashboard</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php" aria-current="page">Dashboard</a><a href="doacoes.php">Doações</a><a href="dispensacao.php">Dispensação</a><a href="estoque.php">Estoque</a><a href="pacientes.php">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button><form method="post" action="logout.php" style="display:inline"><?= campoCsrf() ?><button type="submit">Sair</button></form></header>
<main>
<h1>Visão geral</h1><p class="muted">Acompanhe os indicadores e situações que exigem atenção.</p>
<div class="cards">
<article class="card"><small>Itens cadastrados</small><b><?= e($itens) ?></b><span class="pill">Estoque geral</span></article>
<article class="card"><small>Lotes próximos do vencimento</small><b><?= e($vencendo) ?></b><span class="pill alert">Até 30 dias</span></article>
<article class="card"><small>Itens sem estoque</small><b><?= e($semEstoque) ?></b><span class="pill danger">Reposição necessária</span></article>
<article class="card"><small>Doações recebidas no mês</small><b><?= e($doacoes) ?></b><span class="pill">Lotes registrados</span></article>
</div>
<section><h2>Alertas de estoque</h2><table><thead><tr><th>Medicamento</th><th>Lote</th><th>Validade</th><th>Quantidade</th><th>Situação</th></tr></thead><tbody>
<?php foreach ($alertas as $a): ?>
<tr><td><?= e($a['principio_ativo'] . ' ' . $a['dosagem']) ?></td><td><?= e($a['codigo_lote']) ?></td><td><?= date('d/m/Y', strtotime($a['data_validade'])) ?></td><td><?= e($a['quantidade_atual']) ?></td><td><span class="pill <?= $a['situacao'] == 'Vence em breve' ? 'alert' : 'danger' ?>"><?= $a['situacao'] ?></span></td></tr>
<?php endforeach; ?>
</tbody></table></section>
</main>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alerts.js"></script>
<script src="../assets/js/theme.js"></script>
</body>
</html>
