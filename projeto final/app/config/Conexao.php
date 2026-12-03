<?php
/**
 * Conexão PDO com MySQL.
 * Configure as variáveis de ambiente DB_HOST, DB_NAME, DB_USER e DB_PASS.
 * Para XAMPP padrão, DB_USER costuma ser "root" e DB_PASS fica vazio.
 */
$host    = getenv('DB_HOST') ?: '127.0.0.1';
$banco   = getenv('DB_NAME') ?: 'db_farmacia_solidaria';
$usuario = getenv('DB_USER') ?: 'root';
$senha   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '&tec77@info!';

date_default_timezone_set('America/Sao_Paulo');

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$banco};charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados. Confira as configurações em app/config/Conexao.php.');
}

function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function v($campo) {
    return trim((string) ($_POST[$campo] ?? ''));
}

function mensagem($ex) {
    if (!$ex instanceof PDOException) {
        return $ex->getMessage();
    }
    return match ($ex->errorInfo[1] ?? 0) {
        1644 => $ex->errorInfo[2],
        1062 => 'Já existe um registro com este CPF ou número de lote.',
        1451 => 'Este paciente possui dispensações e não pode ser excluído.',
        default => 'Erro no banco de dados. Confira os dados informados.',
    };
}

function aviso($erro) {
    if ($erro) {
        return '<div class="notice warning" role="alert">' . e($erro) . '</div>';
    }
    return isset($_GET['ok']) ? '<div class="notice" role="status">Operação realizada com sucesso.</div>' : '';
}
