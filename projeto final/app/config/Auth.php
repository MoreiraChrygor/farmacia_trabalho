<?php
declare(strict_types=1);
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$isHttps,'httponly'=>true,'samesite'=>'Lax']);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function tokenCsrf(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function campoCsrf(): string {
    return '<input type="hidden" name="csrf_token" value="'.htmlspecialchars(tokenCsrf(), ENT_QUOTES, 'UTF-8').'">';
}
function exigirCsrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $token=(string)($_POST['csrf_token']??''); $esperado=(string)($_SESSION['csrf_token']??'');
    if ($esperado==='' || !hash_equals($esperado,$token)) {
        http_response_code(419); exit('Solicitação expirada ou inválida. Atualize a página e tente novamente.');
    }
}
function exigirLogin(): void {
    if (empty($_SESSION['usuario_id'])) { header('Location: login.php'); exit; }
}
