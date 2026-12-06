<?php
declare(strict_types=1);

// Este utilitário deve ser executado somente pelo terminal, nunca pelo navegador.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$nome = trim((string) (getenv('ADMIN_NAME') ?: ''));
$usuario = trim((string) (getenv('ADMIN_USER') ?: ''));
$senha = getenv('ADMIN_PASSWORD');

if ($nome === '' || mb_strlen($nome) > 100) {
    fwrite(STDERR, "Defina ADMIN_NAME com um nome de até 100 caracteres.\n");
    exit(1);
}

if ($usuario === '' || mb_strlen($usuario) > 60) {
    fwrite(STDERR, "Defina ADMIN_USER com um usuário de até 60 caracteres.\n");
    exit(1);
}

if ($senha === false || strlen($senha) < 12) {
    fwrite(STDERR, "Defina ADMIN_PASSWORD com pelo menos 12 caracteres.\n");
    exit(1);
}

require_once __DIR__ . '/../app/config/Conexao.php';

try {
    // Impede que este utilitário seja usado para criar administradores adicionais.
    $verifica = $pdo->query(
        "SELECT id FROM tbl_usuarios WHERE perfil = 'administrador' LIMIT 1"
    );

    if ($verifica->fetch()) {
        fwrite(STDERR, "Já existe um administrador cadastrado. Nenhuma alteração foi feita.\n");
        exit(1);
    }

    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $insere = $pdo->prepare(
        "INSERT INTO tbl_usuarios (nome, usuario, senha_hash, perfil, ativo)
         VALUES (:nome, :usuario, :senha_hash, 'administrador', 1)"
    );

    $insere->execute([
        'nome' => $nome,
        'usuario' => $usuario,
        'senha_hash' => $hash,
    ]);

    fwrite(STDOUT, "Administrador criado com sucesso. Usuário: {$usuario}\n");
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    fwrite(STDERR, "Não foi possível criar o administrador. Verifique a conexão e a migração do banco.\n");
    exit(1);
}
