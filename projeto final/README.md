# Farmácia Solidária — Projeto final

Sistema acadêmico em PHP e MySQL para cadastro de pacientes, doações, consulta de estoque e dispensação.

## Estrutura
- `app/config/Conexao.php`: conexão PDO.
- `app/config/Auth.php`: sessão, autenticação e CSRF.
- `public/`: páginas PHP, login e logout.
- `assets/`: CSS e JavaScript.
- `database/farmacia_solidaria.sql`: instalação de banco novo.
- `database/migrations/`: atualizações incrementais.
- `scripts/criar_admin.php`: criação do administrador via terminal.
- `docs/`: documentação técnica.

## Requisitos
PHP 8+, extensões PDO e pdo_mysql, MySQL 8.0.16+ compatível com procedures, triggers e views.

## Banco novo
1. Inicie MySQL e Apache.
2. Importe `database/farmacia_solidaria.sql`.
3. Configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS`.
4. Crie o administrador no terminal, dentro desta pasta:

PowerShell:
```powershell
$env:ADMIN_NAME="Administrador"
$env:ADMIN_USER="admin"
$env:ADMIN_PASSWORD="DefinaUmaSenhaForteCom12"
php scripts/criar_admin.php
```

Linux/macOS:
```bash
ADMIN_NAME="Administrador" ADMIN_USER="admin" ADMIN_PASSWORD="DefinaUmaSenhaForteCom12" php scripts/criar_admin.php
```

5. Execute `php -S localhost:8000 -t public` e abra `http://localhost:8000`.

## Banco existente
Execute uma única vez e nesta ordem:
1. `database/migrations/001_criar_tbl_usuarios.sql`
2. `database/migrations/002_completar_dados_operacionais.sql`

Não importe o SQL principal sobre uma base que precise preservar: ele recria o banco.

## Integração e segurança
Todas as páginas internas exigem autenticação; os formulários POST usam tokens CSRF; as consultas são parametrizadas por PDO. Pacientes, doações e dispensações persistem os campos exibidos nos formulários. A procedure `sp_dispensar_completa` grava os dados da saída e aciona o trigger de baixa de estoque na mesma transação.

Use credenciais externas ao repositório e uma conta MySQL com privilégios mínimos. A inspeção do código não substitui o teste funcional com MySQL no ambiente local.
