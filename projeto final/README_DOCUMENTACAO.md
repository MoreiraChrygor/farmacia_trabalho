# Farmácia Solidária — Sistema de gerenciamento de estoque

Sistema web acadêmico para apoiar o controle de medicamentos, lotes, doações, dispensações e pacientes da Farmácia Solidária.

**Repositório:** https://github.com/MoreiraChrygor/farmacia_trabalho

## 1. Visão geral

O sistema reúne cinco módulos:

- **Dashboard:** apresenta indicadores gerais e alertas relacionados ao estoque.
- **Doações:** registra a entrada de lotes e permite acrescentar quantidades a lotes existentes.
- **Dispensação:** registra a saída de itens vinculada a um paciente e a um lote.
- **Estoque:** consulta lotes, quantidades, validade e situação, com filtros.
- **Pacientes:** cadastra, consulta, edita e exclui pacientes.

A aplicação usa PHP para processar formulários e consultar o banco MySQL. O HTML é renderizado dentro das páginas PHP; o CSS controla a apresentação; o JavaScript oferece alertas e alternância de tema.

## 2. Tecnologias e responsabilidades

| Tecnologia | Uso no projeto |
|---|---|
| HTML5 | Estrutura das páginas e formulários, incorporada aos arquivos `.php` |
| CSS3 | Layout, identidade visual, responsividade e temas |
| JavaScript | Alertas/confirmações com SweetAlert2 e alternância claro/escuro |
| JSON/JSONC | Configuração de depuração do VS Code em `.vscode/launch.json`; não há API JSON nem arquivos JSON de dados |
| PHP 8.0+ | Processamento no servidor, validações, consultas e operações via PDO |
| MySQL | Persistência, relacionamentos, integridade, procedure, trigger, função e view |
| Git/GitHub | Versionamento e hospedagem do código |

## 3. Estrutura do projeto

```text
farmacia_trabalho/
├── .vscode/
│   └── launch.json
├── css/
│   ├── dashboard.css
│   ├── dispensacao.css
│   ├── doacoes.css
│   ├── estoque.css
│   ├── pacientes.css
│   └── theme.css
├── js/
│   ├── alerts.js
│   └── theme.js
├── Conexao.php
├── dashboard.php
├── doacoes.php
├── dispensacao.php
├── estoque.php
├── pacientes.php
├── farmacia_solidaria.sql
└── README.md
```

> Os arquivos HTML estão incorporados às páginas PHP. No pacote do backend analisado não existem páginas `.html` independentes.

## 4. Módulos e arquivos

| Arquivo | Responsabilidade |
|---|---|
| `Conexao.php` | Cria a conexão PDO com MySQL e disponibiliza funções auxiliares de escape, leitura de formulário e mensagens |
| `dashboard.php` | Consulta indicadores, lotes próximos do vencimento, itens sem estoque e alertas |
| `doacoes.php` | Valida a entrada, cria ou atualiza lote e registra a linha correspondente na tabela de demonstração de doações |
| `dispensacao.php` | Lista pacientes e lotes aptos, chama `sp_dispensar` e atualiza a data informada |
| `estoque.php` | Consulta lotes e aplica filtros por princípio ativo, dosagem, lote e situação |
| `pacientes.php` | Cadastra, pesquisa, edita e exclui pacientes |
| `css/*.css` | Estilos específicos de cada módulo |
| `css/theme.css` | Variáveis e regras comuns aos temas claro e escuro |
| `js/alerts.js` | Funções de alerta, toast e confirmação de exclusão |
| `js/theme.js` | Alterna o tema e guarda a preferência no `localStorage` |
| `.vscode/launch.json` | Configuração de inicialização do Chrome no VS Code |
| `farmacia_solidaria.sql` | Criação do banco, tabelas, dados de teste, regras e consultas SQL |

## 5. Banco de dados

O script cria o banco `db_farmacia_solidaria`, usando `utf8mb4`.

### Tabelas

| Tabela | Finalidade | Campos principais |
|---|---|---|
| `tbl_pacientes` | Cadastro de pacientes | `id`, `cpf`, `nome`, `telefone` |
| `tbl_medicamentos` | Catálogo de medicamentos | `id`, `principio_ativo`, `dosagem`, `controlado` |
| `tbl_lotes` | Lotes e saldo atual | `id`, `codigo_lote`, `id_medicamento`, `quantidade_atual`, `data_validade` |
| `tbl_dispensacoes` | Histórico de saídas | `id`, `id_paciente`, `id_lote`, `quantidade_retirada`, `data_hora` |
| `tbl_planilha_doacoes` | Planilha de origem/desnormalizada usada para demonstrar a migração | `linha`, `codigo_lote`, `principio_ativo`, `dosagem`, `controlado`, `quantidade`, `data_validade` |

### Relacionamentos

- Um medicamento pode possuir vários lotes.
- Um paciente pode possuir várias dispensações.
- Um lote pode aparecer em várias dispensações.
- Cada dispensação referencia um paciente e um lote.

### Recursos programáveis do banco

- `fn_status_validade`: classifica a validade como vencida, em alerta (até 30 dias) ou válida.
- `trg_dispensacao_baixa_estoque`: reduz automaticamente o saldo do lote após a inserção de uma dispensação.
- `sp_dispensar`: valida lote, validade e quantidade; utiliza transação e tratamento de exceções.
- `vw_estoque_apto_entrega`: apresenta lotes com saldo positivo e dentro da validade.
- Índices: princípio ativo e data de validade.
- Restrições: CPF e código de lote únicos, chaves estrangeiras e verificações de quantidade.

### Normalização

A `tbl_planilha_doacoes` representa uma origem com informações repetidas. O script demonstra a separação dos dados em tabelas próprias: medicamentos, lotes, pacientes e dispensações. Usa `SELECT DISTINCT` para cadastrar medicamentos sem duplicação, `JOIN` para localizar a chave do medicamento e `ON DUPLICATE KEY UPDATE` para somar quantidades de um lote já existente. A estrutura separa os atributos de cada entidade e usa chaves estrangeiras para manter os relacionamentos.

## 6. Regras de negócio implementadas

1. Quantidades de lote não podem ficar negativas.
2. A quantidade retirada em uma dispensação deve ser maior que zero.
3. Não é permitida a dispensação de lote vencido.
4. Não é permitida a retirada de quantidade superior ao saldo.
5. A procedure bloqueia lote inexistente e desfaz a operação em caso de erro.
6. O trigger realiza a baixa do estoque após a inserção da dispensação.
7. A view retorna apenas lotes com saldo e validade aptos.
8. Na doação, a página valida quantidade positiva e impede validade anterior à data atual.
9. Ao adicionar quantidade a lote existente, o backend confere código, medicamento, dosagem e validade.

## 7. Como instalar e executar

### Requisitos

- PHP 8.0 ou superior, com extensão PDO MySQL habilitada.
- MySQL compatível com procedures, triggers, views e constraints `CHECK` (recomenda-se MySQL 8.0.16 ou superior).
- Navegador moderno.
- VS Code é opcional.

### Passo 1 — Clonar

```bash
git clone https://github.com/MoreiraChrygor/farmacia_trabalho.git
cd farmacia_trabalho
```

### Passo 2 — Criar o banco

Na pasta que contém `farmacia_solidaria.sql`, execute:

```bash
mysql -u root -p < farmacia_solidaria.sql
```

**Atenção:** o script começa com `DROP DATABASE IF EXISTS db_farmacia_solidaria`. Isso apaga o banco de mesmo nome antes de recriá-lo. Execute somente em ambiente de desenvolvimento e após confirmar que não há dados importantes.

### Passo 3 — Configurar a conexão

Abra `Conexao.php` e configure host, nome do banco, usuário e senha conforme o MySQL local. O arquivo entregue usa `127.0.0.1`, o banco `db_farmacia_solidaria`, usuário `root` e um valor de senha de preenchimento.

Não publique senhas reais no Git. Em um ambiente real, use variáveis de ambiente e um usuário MySQL com permissões mínimas.

**Compatibilidade de nome:** as páginas fazem `require 'conexao.php'`, mas o arquivo do pacote está nomeado `Conexao.php`. Sistemas Linux diferenciam maiúsculas e minúsculas. Padronize o nome do arquivo e os `require` antes de executar nesse ambiente.

### Passo 4 — Iniciar o servidor PHP

Na raiz do projeto:

```bash
php -S localhost:8080
```

Acesse:

```text
http://localhost:8080/dashboard.php
```

O `launch.json` do VS Code está configurado para abrir `http://localhost:8080`; para iniciar diretamente a página principal, ajuste a URL para `/dashboard.php`.

## 8. HTML, CSS, JavaScript e JSON

### HTML

As páginas usam HTML5 semântico, formulários `POST` para operações de cadastro e formulários `GET` para filtros e pesquisas. O HTML está escrito diretamente nos arquivos PHP, permitindo inserir dados consultados no MySQL.

### CSS

Cada módulo possui uma folha de estilo própria. `theme.css` centraliza variáveis do tema claro/escuro. A identidade visual utiliza azul, vermelho, superfícies claras, cartões, painéis, tabelas e ajustes responsivos.

### JavaScript

- `alerts.js`: `mostrarAlerta`, `confirmarAcao` e `mostrarToast`; também intercepta o envio do formulário de exclusão para pedir confirmação.
- `theme.js`: alterna tema claro/escuro, atualiza o botão e guarda a escolha em `localStorage`.
- SweetAlert2 é carregado por CDN nas páginas. Portanto, os alertas dessa biblioteca dependem de conexão à internet.

### JSON/JSONC

O único arquivo de configuração desse tipo no pacote é `.vscode/launch.json`, usado pelo VS Code para iniciar o Chrome em `localhost:8080`. Ele não representa dados do sistema. O arquivo contém comentários, sendo tecnicamente JSONC (JSON com comentários). Não foi identificada API que receba ou devolva JSON.

## 9. Limitações conhecidas do pacote

A documentação descreve o código recebido, sem afirmar que os pontos abaixo já foram corrigidos:

- O arquivo `Conexao.php` tem diferença de maiúsculas/minúsculas em relação ao nome usado nos `require`.
- A conexão PHP utiliza `root`; o usuário restrito `voluntario` criado no SQL não é usado pelas páginas PHP.
- Não há autenticação/autorização de usuários nem proteção CSRF implementada.
- O formulário de doações contém doador, data de recebimento, responsável e observações, mas esses dados não possuem colunas na tabela atual e não são persistidos.
- O formulário de dispensação contém número da receita, profissional responsável e observações; esses campos não são gravados.
- O campo de data da dispensação é aplicado por um `UPDATE` separado após a procedure; se a segunda operação falhar, a data pode permanecer com o valor original.
- O cadastro de pacientes exibe nascimento, e-mail, cartão SUS e endereço, mas a tabela atual armazena somente CPF, nome e telefone.
- O CPF é exigido pelo PHP, embora o campo não esteja marcado como obrigatório no formulário.
- O Dashboard exibe `--` para doações recebidas no mês porque o banco não registra a data de recebimento.
- A exclusão de paciente pode ser impedida pela chave estrangeira quando há dispensações associadas.
- O script SQL cria uma conta `voluntario` com senha de exemplo. Troque-a e não reutilize credenciais de demonstração.
- Não há teste de integração automatizado incluído no pacote.

## 10. Segurança e dados de demonstração

Os dados inseridos pelo SQL são dados de teste. Não devem ser tratados como cadastros reais. Antes de qualquer uso fora de ambiente acadêmico, recomenda-se implementar autenticação, controle de acesso por perfil, proteção CSRF, validação no servidor, configuração segura de credenciais, registro de auditoria e política de cópias de segurança.

## 11. Verificação técnica

Na inspeção do pacote, os seis arquivos PHP passaram na verificação de sintaxe (`php -l`). Essa verificação não comprova conexão com MySQL, funcionamento dos formulários ou comportamento em produção. A execução integrada precisa ser testada em um ambiente configurado.

## 12. Documentação complementar

A documentação técnica detalhada está em [`docs/Documentacao_Tecnica.md`](docs/Documentacao_Tecnica.md), com arquitetura, módulos, banco de dados, fluxo de dados, regras, configuração, limitações e recomendações.

## 13. Versionamento

O projeto utiliza Git. Recomenda-se manter mensagens de commit claras, por exemplo:

```text
feat(estoque): add inventory consultation
fix(conexao): standardize connection filename
docs(readme): update project documentation
```
