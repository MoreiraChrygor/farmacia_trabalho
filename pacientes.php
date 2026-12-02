
<?php
require_once 'Conexao.php';

$erro = '';
$f = [];
$pacientes = [];

try {

    // Verifica as colunas existentes na tabela
    $colunasConsulta = $pdo->query(
        "DESCRIBE tbl_pacientes"
    );

    $colunas = $colunasConsulta->fetchAll(PDO::FETCH_COLUMN);

    // Campos permitidos para cadastro
    $campos = [
        'nome'       => 'nome',
        'cpf'        => 'cpf',
        'telefone'   => 'telefone',
        'nascimento'  => 'nascimento',
        'email'      => 'email',
        'cartao'     => 'cartao',
        'endereco'   => 'endereco'
    ];

    // Compatibilidade com nomes alternativos de colunas
    $alternativas = [
        'nascimento' => 'data_nascimento',
        'cartao'     => 'cartao_sus'
    ];

    // Recebe os dados do formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $f = $_POST;

        try {

            // EXCLUSÃO
            if (!empty($_POST['excluir_id'])) {

                $id = filter_var(
                    $_POST['excluir_id'],
                    FILTER_VALIDATE_INT
                );

                if (!$id || $id < 1) {
                    throw new Exception('Identificação inválida.');
                }

                $consulta = $pdo->prepare(
                    "DELETE FROM tbl_pacientes WHERE id = ?"
                );

                $consulta->execute([$id]);

            } else {

                // CADASTRO / EDIÇÃO
                $id = trim($_POST['id'] ?? '');

                $nome = trim($_POST['nome'] ?? '');
                $cpf = preg_replace(
                    '/\D/',
                    '',
                    $_POST['cpf'] ?? ''
                );

                if ($nome === '') {
                    throw new Exception('Informe o nome do paciente.');
                }

                if (strlen($cpf) !== 11) {
                    throw new Exception(
                        'Informe um CPF com 11 dígitos.'
                    );
                }

                // Dados recebidos
                $valores = [
                    'nome'       => $nome,
                    'cpf'        => $cpf,
                    'telefone'   => trim($_POST['telefone'] ?? ''),
                    'nascimento'  => trim($_POST['nascimento'] ?? ''),
                    'email'      => trim($_POST['email'] ?? ''),
                    'cartao'     => trim($_POST['cartao'] ?? ''),
                    'endereco'   => trim($_POST['endereco'] ?? '')
                ];

                // Validação de e-mail
                if (
                    $valores['email'] !== '' &&
                    !filter_var(
                        $valores['email'],
                        FILTER_VALIDATE_EMAIL
                    )
                ) {
                    throw new Exception('Informe um e-mail válido.');
                }

                // Monta somente os campos existentes no banco
                $dados = [];

                foreach ($valores as $campo => $valor) {

                    $coluna = $campos[$campo];

                    if (!in_array($coluna, $colunas, true)) {

                        // Verifica nome alternativo da coluna
                        if (
                            isset($alternativas[$campo]) &&
                            in_array(
                                $alternativas[$campo],
                                $colunas,
                                true
                            )
                        ) {
                            $coluna = $alternativas[$campo];
                        } else {
                            continue;
                        }
                    }

                    $dados[$coluna] = $valor;
                }

                // INSERT
                if ($id === '') {

                    $nomes = array_keys($dados);

                    $colunasSQL = implode(
                        ', ',
                        array_map(
                            fn($campo) => "`$campo`",
                            $nomes
                        )
                    );

                    $marcadores = implode(
                        ', ',
                        array_fill(0, count($nomes), '?')
                    );

                    $sql = "INSERT INTO tbl_pacientes
                            ($colunasSQL)
                            VALUES ($marcadores)";

                    $consulta = $pdo->prepare($sql);

                    $consulta->execute(
                        array_values($dados)
                    );

                } else {

                    // UPDATE
                    $id = filter_var(
                        $id,
                        FILTER_VALIDATE_INT
                    );

                    if (!$id || $id < 1) {
                        throw new Exception(
                            'Identificação inválida.'
                        );
                    }

                    $atualizacoes = [];

                    foreach (array_keys($dados) as $campo) {
                        $atualizacoes[] = "`$campo` = ?";
                    }

                    $sql = "UPDATE tbl_pacientes
                            SET " . implode(', ', $atualizacoes) . "
                            WHERE id = ?";

                    $consulta = $pdo->prepare($sql);

                    $dadosAtualizacao = array_values($dados);
                    $dadosAtualizacao[] = $id;

                    $consulta->execute($dadosAtualizacao);
                }
            }

            // Redireciona após sucesso
            header('Location: pacientes.php?ok=1');
            exit;

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            $erro = 'Erro ao salvar. Verifique se o CPF já existe e se os dados estão corretos.';

        } catch (Exception $ex) {

            $erro = $ex->getMessage();
        }
    }

    // CARREGAR PACIENTE PARA EDIÇÃO
    elseif (isset($_GET['editar'])) {

        $id = filter_var(
            $_GET['editar'],
            FILTER_VALIDATE_INT
        );

        if ($id && $id > 0) {

            $consulta = $pdo->prepare(
                "SELECT * FROM tbl_pacientes WHERE id = ?"
            );

            $consulta->execute([$id]);

            $f = $consulta->fetch(PDO::FETCH_ASSOC) ?: [];

            // Compatibilidade com nomes alternativos
            if (
                !isset($f['nascimento']) &&
                isset($f['data_nascimento'])
            ) {
                $f['nascimento'] = $f['data_nascimento'];
            }

            if (
                !isset($f['cartao']) &&
                isset($f['cartao_sus'])
            ) {
                $f['cartao'] = $f['cartao_sus'];
            }
        }
    }

    // BUSCA
    $busca = trim($_GET['busca'] ?? '');
    $termo = '%' . $busca . '%';

    $sql = "SELECT *
            FROM tbl_pacientes
            WHERE nome LIKE ?";

    $parametros = [$termo];

    if (in_array('cpf', $colunas, true)) {
        $sql .= " OR cpf LIKE ?";
        $parametros[] = $termo;
    }

    $sql .= " OR LPAD(id, 4, '0') LIKE ?";
    $parametros[] = $termo;

    $sql .= " ORDER BY nome";

    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);

    $pacientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {

    error_log($ex->getMessage());

    $erro = 'Não foi possível acessar os pacientes. Verifique a conexão com o banco.';
}

// Escape seguro para HTML
function escapePaciente($valor) {
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Farmácia • Pacientes</title>

    <link rel="stylesheet" href="css/pacientes.css">
    <link rel="stylesheet" href="css/theme.css">
</head>

<body>

<header>
    <strong>Farmácia • Gestão de estoque</strong>

    <nav aria-label="Navegação principal">
        <a href="dashboard.php">Dashboard</a>
        <a href="doacoes.php">Doações</a>
        <a href="dispensacao.php">Dispensação</a>
        <a href="estoque.php">Estoque</a>
        <a href="pacientes.php" aria-current="page">Pacientes</a>
    </nav>

    <button
        class="theme-toggle"
        type="button"
        data-theme-toggle
        aria-label="Ativar modo escuro">
        🌙 Modo escuro
    </button>
</header>

<main>

    <h1>Cadastro de pacientes</h1>

    <p class="muted">
        Cadastre, consulte e mantenha os dados dos pacientes atualizados.
    </p>

    <?php if ($erro !== ''): ?>
        <div class="notice warning">
            <?= escapePaciente($erro) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['ok'])): ?>
        <div class="notice">
            Operação realizada com sucesso!
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['excluir'])): ?>

        <section class="panel" id="excluir">

            <div class="notice warning">
                Confirma a exclusão deste paciente?
            </div>

            <form method="post" action="pacientes.php">

                <input
                    type="hidden"
                    name="excluir_id"
                    value="<?= escapePaciente($_GET['excluir']) ?>">

                <div class="actions">

                    <a class="action-link" href="pacientes.php">
                        Cancelar
                    </a>

                    <button class="primary" type="submit">
                        Confirmar exclusão
                    </button>

                </div>

            </form>

        </section>

    <?php endif; ?>

    <section class="panel">

        <h2>Novo paciente / editar cadastro</h2>

        <form method="post" action="pacientes.php">

            <input
                type="hidden"
                name="id"
                value="<?= escapePaciente($f['id'] ?? '') ?>">

            <div class="grid">

                <div class="field">
                    <label for="nome">Nome completo</label>

                    <input
                        id="nome"
                        name="nome"
                        required
                        placeholder="Nome completo do paciente"
                        value="<?= escapePaciente($f['nome'] ?? '') ?>">
                </div>

                <div class="field">
                    <label for="cpf">CPF</label>

                    <input
                        id="cpf"
                        name="cpf"
                        inputmode="numeric"
                        maxlength="14"
                        required
                        placeholder="000.000.000-00"
                        value="<?= escapePaciente($f['cpf'] ?? '') ?>">
                </div>

                <div class="field">
                    <label for="nascimento">Data de nascimento</label>

                    <input
                        id="nascimento"
                        name="nascimento"
                        type="date"
                        value="<?= escapePaciente($f['nascimento'] ?? '') ?>">
                </div>

                <div class="field">
                    <label for="telefone">Telefone</label>

                    <input
                        id="telefone"
                        name="telefone"
                        type="tel"
                        placeholder="(00) 00000-0000"
                        value="<?= escapePaciente($f['telefone'] ?? '') ?>">
                </div>

                <div class="field">
                    <label for="email">E-mail</label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="paciente@email.com"
                        value="<?= escapePaciente($f['email'] ?? '') ?>">
                </div>

                <div class="field">
                    <label for="cartao">Cartão SUS / identificação</label>

                    <input
                        id="cartao"
                        name="cartao"
                        placeholder="Número de identificação"
                        value="<?= escapePaciente($f['cartao'] ?? '') ?>">
                </div>

            </div>

            <div class="field">

                <label for="endereco">Endereço</label>

                <textarea
                    id="endereco"
                    name="endereco"
                    rows="2"
                    placeholder="Rua, número, bairro e cidade"><?= escapePaciente($f['endereco'] ?? '') ?></textarea>

            </div>

            <div class="actions">

                <button class="secondary" type="reset">
                    Limpar
                </button>

                <button class="primary" type="submit">
                    Salvar paciente
                </button>

            </div>

        </form>

    </section>

    <section class="panel">

        <h2>Pacientes cadastrados</h2>

        <form method="get" action="pacientes.php">

            <div class="field">

                <label for="busca">Buscar paciente</label>

                <input
                    id="busca"
                    name="busca"
                    placeholder="Pesquisar por nome ou identificação"
                    value="<?= escapePaciente($_GET['busca'] ?? '') ?>">

            </div>

            <div class="actions">

                <button class="primary" type="submit">
                    Buscar
                </button>

                <a class="action-link" href="pacientes.php">
                    Limpar busca
                </a>

            </div>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Identificação</th>
                        <th>Telefone</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($pacientes as $p): ?>

                        <tr>

                            <td>
                                <?= escapePaciente($p['nome'] ?? '') ?>
                            </td>

                            <td>
                                <?= str_pad(
                                    (string) ($p['id'] ?? ''),
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>
                            </td>

                            <td>
                                <?= escapePaciente($p['telefone'] ?? '') ?>
                            </td>

                            <td>

                                <a
                                    class="action-link"
                                    href="pacientes.php?editar=<?= (int) $p['id'] ?>#nome">
                                    Editar
                                </a>

                                <a
                                    class="action-link"
                                    href="pacientes.php?excluir=<?= (int) $p['id'] ?>#excluir">
                                    Excluir
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$pacientes): ?>

                        <tr>
                            <td colspan="4">
                                Nenhum paciente encontrado.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="muted">
            Os pacientes são carregados diretamente do banco de dados.
        </p>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/alerts.js"></script>
<script src="js/theme.js"></script>

</body>
</html>
