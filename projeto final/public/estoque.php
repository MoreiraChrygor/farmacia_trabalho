<?php
require_once __DIR__ . '/../app/config/Auth.php';
exigirLogin();
require __DIR__ . '/../app/config/Conexao.php';

$situacao = $_GET['situacao'] ?? '';
$classes = ['Disponível' => 'status', 'Vence em breve' => 'status soon',
            'Sem estoque' => 'status empty', 'Vencido' => 'status empty'];

// Filtro vazio vira "%%", que aceita qualquer valor
$consulta = $pdo->prepare(
    "SELECT * FROM (
        SELECT m.principio_ativo, m.dosagem, l.codigo_lote, l.quantidade_atual, l.data_validade,
               CASE WHEN l.quantidade_atual = 0 THEN 'Sem estoque'
                    WHEN l.data_validade < CURDATE() THEN 'Vencido'
                    WHEN l.data_validade <= CURDATE() + INTERVAL 30 DAY THEN 'Vence em breve'
                    ELSE 'Disponível' END AS situacao
        FROM tbl_lotes l
        JOIN tbl_medicamentos m ON m.id = l.id_medicamento
     ) AS estoque
     WHERE principio_ativo LIKE ? AND dosagem LIKE ? AND codigo_lote LIKE ?
       AND (? = '' OR situacao = ?)
     ORDER BY principio_ativo, data_validade"
);
$consulta->execute([
    '%' . ($_GET['principio'] ?? '') . '%',
    '%' . ($_GET['dosagem'] ?? '') . '%',
    '%' . ($_GET['lote'] ?? '') . '%',
    $situacao,
    $situacao,
]);
$itens = $consulta->fetchAll();
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Farmácia • Consulta de estoque</title>
<link rel="stylesheet" href="../assets/css/estoque.css">
<link rel="stylesheet" href="../assets/css/theme.css"></head><body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php">Dashboard</a><a href="doacoes.php">Doações</a><a href="dispensacao.php">Dispensação</a><a href="estoque.php" aria-current="page">Estoque</a><a href="pacientes.php">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button><form method="post" action="logout.php" style="display:inline"><?= campoCsrf() ?><button type="submit">Sair</button></form></header>
<main><h1>Consulta de estoque</h1><p class="muted">Pesquise medicamentos e consulte saldo, lote, validade e situação.</p>
<section class="panel"><form class="filters">
<div><label for="principio">Princípio ativo / medicamento</label><input id="principio" name="principio" placeholder="Ex.: Dipirona" value="<?= e($_GET['principio'] ?? '') ?>"></div>
<div><label for="dosagem">Dosagem</label><input id="dosagem" name="dosagem" placeholder="Ex.: 500 mg" value="<?= e($_GET['dosagem'] ?? '') ?>"></div>
<div><label for="lote">Lote</label><input id="lote" name="lote" placeholder="Número do lote" value="<?= e($_GET['lote'] ?? '') ?>"></div>
<div><label for="situacao">Situação</label><select id="situacao" name="situacao"><option value="">Todas</option><option <?= $situacao == 'Disponível' ? 'selected' : '' ?>>Disponível</option><option <?= $situacao == 'Vence em breve' ? 'selected' : '' ?>>Vence em breve</option><option <?= $situacao == 'Sem estoque' ? 'selected' : '' ?>>Sem estoque</option><option <?= $situacao == 'Vencido' ? 'selected' : '' ?>>Vencido</option></select></div>
<div><button type="submit">Consultar</button></div>
</form></section>
<section class="panel"><h2>Medicamentos cadastrados</h2><p class="muted">Exemplo de resultados para consulta.</p><div class="table-wrap"><table><thead><tr><th>Medicamento</th><th>Dosagem</th><th>Lote</th><th>Quantidade</th><th>Validade</th><th>Status</th></tr></thead><tbody>
<?php foreach ($itens as $i): ?>
<tr><td><?= e($i['principio_ativo']) ?></td><td><?= e($i['dosagem']) ?></td><td><?= e($i['codigo_lote']) ?></td><td><?= e($i['quantidade_atual']) ?></td><td><?= date('d/m/Y', strtotime($i['data_validade'])) ?></td><td><span class="<?= $classes[$i['situacao']] ?>"><?= $i['situacao'] ?></span></td></tr>
<?php endforeach; ?>
<?php if (!$itens): ?><tr><td colspan="6">Nenhum medicamento encontrado.</td></tr><?php endif; ?>
</tbody></table></div></section></main><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alerts.js"></script>
<script src="../assets/js/theme.js"></script>
</body></html>
