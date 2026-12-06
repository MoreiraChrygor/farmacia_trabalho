<?php
declare(strict_types=1);

// Configura a sessão antes de iniciá-la.
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// A conexão disponibiliza $pdo e utiliza as configurações do projeto.
require_once __DIR__ . '/../app/config/Conexao.php';

// Se já estiver autenticado, não exibe novamente o formulário.
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

if (empty($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_login'], $token)) {
        http_response_code(419);
        $mensagem = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } elseif ($usuario === '' || mb_strlen($usuario) > 60 || $senha === '') {
        $mensagem = 'Informe seu usuário e sua senha.';
    } else {
        try {
            // O identificador corresponde à coluna "usuario" de tbl_usuarios.
            $consulta = $pdo->prepare(
                'SELECT id, nome, usuario, senha_hash, perfil
                 FROM tbl_usuarios
                 WHERE usuario = :usuario AND ativo = 1
                 LIMIT 1'
            );
            $consulta->execute(['usuario' => $usuario]);
            $conta = $consulta->fetch();

            if ($conta && password_verify($senha, $conta['senha_hash'])) {
                // Evita fixação de sessão após autenticação bem-sucedida.
                session_regenerate_id(true);

                $_SESSION['usuario_id'] = (int) $conta['id'];
                $_SESSION['usuario_nome'] = $conta['nome'];
                $_SESSION['usuario_login'] = $conta['usuario'];
                $_SESSION['usuario_perfil'] = $conta['perfil'];

                // Gera um novo token para a sessão autenticada.
                $_SESSION['csrf_login'] = bin2hex(random_bytes(32));

                header('Location: dashboard.php');
                exit;
            }

            // Mensagem genérica para não revelar se o usuário existe.
            $mensagem = 'Usuário ou senha inválidos.';
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            http_response_code(500);
            $mensagem = 'Não foi possível validar o acesso agora. Tente novamente mais tarde.';
        }
    }

    // O token enviado não pode ser reutilizado.
    $_SESSION['csrf_login'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>Entrar • Farmácia Solidária</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #243247;
            background: #f5f7fb;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 28px 16px;
            background:
                radial-gradient(circle at 12% 12%, rgba(48, 116, 206, .09), transparent 28rem),
                #f5f7fb;
        }

        .login-card {
            width: min(100%, 430px);
            padding: 42px;
            border: 1px solid #e5eaf1;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 22px 60px rgba(31, 49, 75, .09);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 34px;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: #fff;
            background: #2867b2;
            font-size: 25px;
            font-weight: 700;
        }

        .brand-name { margin: 0; font-size: 16px; font-weight: 700; }
        .brand-caption { margin: 3px 0 0; color: #78869a; font-size: 12px; }

        h1 { margin: 0 0 8px; font-size: 27px; letter-spacing: -.7px; }
        .intro { margin: 0 0 28px; color: #718096; font-size: 14px; line-height: 1.6; }

        .notice {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid #f2d49b;
            border-radius: 10px;
            color: #805b17;
            background: #fff9eb;
            font-size: 13px;
            line-height: 1.5;
        }

        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 650; }

        input {
            width: 100%;
            min-height: 48px;
            padding: 0 14px;
            border: 1px solid #dce3ec;
            border-radius: 10px;
            outline: none;
            color: #243247;
            background: #fbfcfe;
            font: inherit;
            font-size: 14px;
            transition: border-color .18s, box-shadow .18s;
        }

        input:focus {
            border-color: #3478c8;
            box-shadow: 0 0 0 3px rgba(52, 120, 200, .13);
        }

        .submit {
            width: 100%;
            min-height: 49px;
            margin-top: 7px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: #2867b2;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .18s, transform .18s;
        }

        .submit:hover { background: #205895; }
        .submit:active { transform: translateY(1px); }

        .footer {
            margin: 26px 0 0;
            color: #8a96a7;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-card { padding: 30px 23px; }
            h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">+</div>
            <div>
                <p class="brand-name">Farmácia Solidária</p>
                <p class="brand-caption">Gestão de estoque e dispensação</p>
            </div>
        </div>

        <h1>Acesse sua conta</h1>
        <p class="intro">Entre com suas credenciais para acessar o ambiente de gestão.</p>

        <?php if ($mensagem !== ''): ?>
            <div class="notice" role="alert"><?= e($mensagem) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" autocomplete="on">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_login']) ?>">

            <div class="field">
                <label for="usuario">Usuário</label>
                <input
                    id="usuario"
                    name="usuario"
                    type="text"
                    placeholder="Digite seu usuário"
                    value="<?= e($usuario) ?>"
                    autocomplete="username"
                    maxlength="60"
                    required
                >
            </div>

            <div class="field">
                <label for="senha">Senha</label>
                <input
                    id="senha"
                    name="senha"
                    type="password"
                    placeholder="Digite sua senha"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button class="submit" type="submit">Entrar</button>
        </form>

        <p class="footer">Acesso restrito a usuários autorizados.<br>Farmácia Solidária</p>
    </main>
</body>
</html>
