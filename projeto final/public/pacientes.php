<?php
require_once __DIR__ . '/../app/config/Auth.php';
exigirLogin();
exigirCsrf();
require __DIR__ . '/../app/config/Conexao.php';
$erro = '';
$f = $_POST; // dados que preenchem o formulário

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (v('excluir_id') != '') {
            $pdo->prepare("DELETE FROM tbl_pacientes WHERE id = ?")->execute([v('excluir_id')]);
        } else {
            $cpf = preg_replace('/\D/', '', v('cpf')); // mantém só os números
            if (v('nome') == '') throw new Exception('Informe o nome.');
            if (strlen($cpf) != 11) throw new Exception('Informe um CPF com 11 dígitos.');

            if (v('nascimento') == '' || v('nascimento') > date('Y-m-d')) throw new Exception('Informe uma data de nascimento válida.');
            $dados = [v('nome'), $cpf, v('telefone'), v('nascimento'), v('email') ?: null, v('cartao') ?: null, v('endereco') ?: null];

            if (v('id') == '') {
                $sql = "INSERT INTO tbl_pacientes (nome, cpf, telefone, data_nascimento, email, cartao_sus, endereco) VALUES (?, ?, ?, ?, ?, ?, ?)";
            } else {
                $sql = "UPDATE tbl_pacientes SET nome = ?, cpf = ?, telefone = ?, data_nascimento = ?, email = ?, cartao_sus = ?, endereco = ? WHERE id = ?";
                $dados[] = v('id');
            }
            $pdo->prepare($sql)->execute($dados);
        }
        header('Location: pacientes.php?ok=1');
        exit;
    } catch (Exception $ex) {
        $erro = mensagem($ex);
    }
} elseif (isset($_GET['editar'])) {
    $consulta = $pdo->prepare("SELECT * FROM tbl_pacientes WHERE id = ?");
    $consulta->execute([$_GET['editar']]);
    $f = $consulta->fetch() ?: [];
}

// Lista de pacientes, com busca por nome, CPF ou identificação
$termo = '%' . ($_GET['busca'] ?? '') . '%';
$consulta = $pdo->prepare("SELECT * FROM tbl_pacientes
                           WHERE nome LIKE ? OR cpf LIKE ? OR LPAD(id, 4, '0') LIKE ?
                           ORDER BY nome");
$consulta->execute([$termo, $termo, $termo]);
$pacientes = $consulta->fetchAll();
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Farmácia • Pacientes</title>
<link rel="stylesheet" href="../assets/css/pacientes.css">
<link rel="stylesheet" href="../assets/css/theme.css"></head><body>
<header><strong>Farmácia • Gestão de estoque</strong><nav aria-label="Navegação principal"><a href="dashboard.php">Dashboard</a><a href="doacoes.php">Doações</a><a href="dispensacao.php">Dispensação</a><a href="estoque.php">Estoque</a><a href="pacientes.php" aria-current="page">Pacientes</a></nav><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ativar modo escuro">🌙 Modo escuro</button><form method="post" action="logout.php" style="display:inline"><?= campoCsrf() ?><button type="submit">Sair</button></form></header>
<main><h1>Cadastro de pacientes</h1><p class="muted">Cadastre, consulte e mantenha os dados dos pacientes atualizados.</p>
<?= aviso($erro) ?>
<?php if (isset($_GET['excluir'])): ?>
<section class="panel" id="excluir"><div class="notice warning">Confirma a exclusão deste paciente?</div><form method="post" action="pacientes.php"><?= campoCsrf() ?><input type="hidden" name="excluir_id" value="<?= e($_GET['excluir']) ?>"><div class="actions"><a class="action-link" href="pacientes.php">Cancelar</a><button class="primary" type="submit">Confirmar exclusão</button></div></form></section>
<?php endif; ?>
<section class="panel"><h2>Novo paciente / editar cadastro</h2><form method="post"><?= campoCsrf() ?><input type="hidden" name="id" value="<?= e($f['id'] ?? '') ?>">
<div class="grid">
<div class="field"><label for="nome">Nome completo</label><input id="nome" name="nome" required placeholder="Nome completo do paciente" value="<?= e($f['nome'] ?? '') ?>"></div>
<div class="field"><label for="cpf">CPF</label><input id="cpf" name="cpf" inputmode="numeric" placeholder="000.000.000-00" required value="<?= e($f['cpf'] ?? '') ?>"></div>
<div class="field"><label for="nascimento">Data de nascimento</label><input id="nascimento" name="nascimento" type="date" required value="<?= e($f['data_nascimento'] ?? '') ?>"></div>
<div class="field"><label for="telefone">Telefone</label><input id="telefone" name="telefone" type="tel" placeholder="(00) 00000-0000" value="<?= e($f['telefone'] ?? '') ?>"></div>
<div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" placeholder="paciente@email.com" value="<?= e($f['email'] ?? '') ?>"></div>
<div class="field"><label for="cartao">Cartão SUS / identificação</label><input id="cartao" name="cartao" placeholder="Número de identificação" value="<?= e($f['cartao'] ?? '') ?>"></div>
</div>
<div class="field"><label for="endereco">Endereço</label><textarea id="endereco" name="endereco" rows="2" placeholder="Rua, número, bairro e cidade"><?= e($f['endereco'] ?? '') ?></textarea></div>
<div class="actions"><button class="secondary" type="reset">Limpar</button><button class="primary" type="submit">Salvar paciente</button></div>
</form></section>
<form id="form-busca" method="get" hidden></form>
<section class="panel"><h2>Pacientes cadastrados</h2><div class="field"><label for="busca">Buscar paciente</label><input id="busca" name="busca" placeholder="Pesquisar por nome ou identificação" value="<?= e($_GET['busca'] ?? '') ?>" form="form-busca"></div><div class="table-wrap"><table><thead><tr><th>Nome</th><th>Identificação</th><th>Telefone</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($pacientes as $p): ?>
<tr><td><?= e($p['nome']) ?></td><td><?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></td><td><?= e($p['telefone']) ?></td><td><a class="action-link" href="pacientes.php?editar=<?= $p['id'] ?>#nome">Editar</a><a class="action-link" href="pacientes.php?excluir=<?= $p['id'] ?>#excluir">Excluir</a></td></tr>
<?php endforeach; ?>
<?php if (!$pacientes): ?><tr><td colspan="4">Nenhum paciente encontrado.</td></tr><?php endif; ?>
</tbody></table></div></section>
</main><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alerts.js"></script>
<script src="../assets/js/theme.js"></script>
</body></html>
