<?php
require_once __DIR__ . '/../app/config/Auth.php';
header('Location: ' . (!empty($_SESSION['usuario_id']) ? 'dashboard.php' : 'login.php'));
exit;
