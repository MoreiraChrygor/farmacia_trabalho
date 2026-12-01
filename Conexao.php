<?php
// Dados do banco: altere aqui
$host    = '127.0.0.1';
$banco   = 'db_farmacia_solidaria';
$usuario = 'root';
$senha   = 'XXXXXXXXX';

date_default_timezone_set('America/Sao_Paulo');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    exit('Erro ao conectar ao banco de dados. Confira o arquivo conexao.php.');
}

// Escapa o texto antes de mostrar na página
function e($texto) {
    return htmlspecialchars((string) $texto);
}

// Lê um campo enviado pelo formulário
function v($campo) {
    return trim((string) ($_POST[$campo] ?? ''));
}

// Mensagem de erro para o usuário
function mensagem($ex) {
    if (!$ex instanceof PDOException) {
        return $ex->getMessage();
    }
    return match ($ex->errorInfo[1] ?? 0) {
        1644    => $ex->errorInfo[2], // mensagens da procedure sp_dispensar
        1062    => 'Já existe um registro com este CPF ou número de lote.',
        1451    => 'Este paciente possui dispensações e não pode ser excluído.',
        default => 'Erro no banco de dados. Confira os dados informados.',
    };
}

// Caixa de sucesso ou erro
function aviso($erro) {
    if ($erro) {
        return '<div class="notice warning" role="alert">' . e($erro) . '</div>';
    }
    return isset($_GET['ok']) ? '<div class="notice" role="status">Operação realizada com sucesso.</div>' : '';
}
