# Documentação técnica — Farmácia Solidária

## 1. Arquitetura
Aplicação PHP com HTML renderizado no servidor, PDO para acesso ao MySQL, CSS e JavaScript em `assets/`.

## 2. Componentes
- `app/config/Conexao.php`: conexão PDO e funções auxiliares.
- `app/config/Auth.php`: sessão, autenticação e proteção CSRF.
- `public/index.php`: encaminha ao login ou Dashboard.
- `public/login.php` e `public/logout.php`: autenticação e encerramento da sessão.
- `public/dashboard.php`: indicadores e alertas.
- `public/doacoes.php`: registro de entradas e atualização de lotes.
- `public/dispensacao.php`: saída por procedure.
- `public/estoque.php`: consulta e filtros.
- `public/pacientes.php`: CRUD.
- `database/migrations/`: evolução incremental do banco.

## 3. Segurança
As páginas internas exigem sessão autenticada. O login consulta usuários ativos por prepared statement, verifica o hash com `password_verify()` e regenera o ID da sessão. Cookies usam HttpOnly e SameSite=Lax, com Secure quando HTTPS está ativo. Todos os formulários POST exigem token CSRF. O logout encerra sessão e remove o cookie.

O sistema autentica usuários, mas ainda não aplica permissões distintas por perfil. Configure credenciais do banco por variáveis de ambiente e utilize uma conta MySQL de privilégios mínimos.

## 4. Módulos
- **Dashboard:** consulta medicamentos, lotes próximos do vencimento, itens sem estoque e doações do mês por `data_recebimento`.
- **Doações:** valida quantidade, validade e recebimento; grava lote, quantidade, doador, responsável e observações dentro de transação.
- **Dispensação:** chama `sp_dispensar_completa` para gravar paciente, lote, quantidade, data, receita, profissional e observações atomicamente. O trigger reduz o saldo do lote na mesma transação.
- **Estoque:** consulta lotes e calcula situação por saldo e validade; filtros usam parâmetros PDO.
- **Pacientes:** CRUD com nome, CPF, telefone, nascimento, e-mail, cartão SUS e endereço.

## 5. Banco de dados
Tabelas: `tbl_usuarios`, `tbl_pacientes`, `tbl_medicamentos`, `tbl_lotes`, `tbl_dispensacoes` e `tbl_planilha_doacoes`.

Objetos SQL: `fn_status_validade`, `sp_dispensar` (rotina original de demonstração), `sp_dispensar_completa` (utilizada pelo PHP), `trg_dispensacao_baixa_estoque` e `vw_estoque_apto_entrega`.

## 6. Instalação e atualização
Para banco novo, importe `database/farmacia_solidaria.sql`. O script contém `DROP DATABASE`; não o execute sobre dados que deseja preservar.

Para banco existente, execute uma única vez:
1. `database/migrations/001_criar_tbl_usuarios.sql`
2. `database/migrations/002_completar_dados_operacionais.sql`

Configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS`. Crie o administrador pelo terminal com `scripts/criar_admin.php` e as variáveis `ADMIN_NAME`, `ADMIN_USER` e `ADMIN_PASSWORD`. Inicie com `php -S localhost:8000 -t public` dentro da pasta da aplicação.

## 7. Limites e validação
O perfil armazenado ainda não determina permissões por função. SweetAlert2 depende de CDN. Execute as migrações uma única vez e faça backup antes. O código foi revisado, mas não se declara teste de ponta a ponta com MySQL/navegador concluído.
