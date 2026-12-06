# DOCUMENTAÇÃO TÉCNICA
## Sistema Farmácia Solidária — Gerenciamento de estoque

**Projeto:** farmacia_trabalho  
**Repositório:** https://github.com/MoreiraChrygor/farmacia_trabalho  
**Banco:** `db_farmacia_solidaria`  
**Linguagens e tecnologias:** HTML5, CSS3, JavaScript, PHP, MySQL e configuração JSONC  
**Natureza:** projeto acadêmico

---

## 1. Apresentação

O Farmácia Solidária é um sistema web acadêmico destinado ao gerenciamento de informações de medicamentos, lotes, entradas por doação, dispensações e pacientes. Seu propósito é organizar o acompanhamento do estoque, facilitar consultas e apoiar a identificação de situações que exigem atenção, como saldo zerado e validade próxima.

A documentação foi elaborada a partir do conteúdo da conversa de desenvolvimento e, principalmente, da inspeção do pacote Backend PHP e do script SQL fornecidos. Quando uma funcionalidade não está implementada ou não pode ser confirmada, isso é indicado como limitação, sem tratá-la como concluída.

## 2. Objetivos

### 2.1 Objetivo geral

Descrever tecnicamente a estrutura, as tecnologias, os módulos, o modelo de dados, as regras de negócio e os procedimentos de execução do sistema Farmácia Solidária.

### 2.2 Objetivos específicos

- Explicar a divisão de responsabilidades entre interface, backend e banco de dados.
- Documentar os cinco módulos funcionais.
- Descrever tabelas, relacionamentos, índices, restrições e objetos programáveis do MySQL.
- Explicar o fluxo de cadastro de doações e dispensações.
- Registrar as tecnologias HTML, CSS, JavaScript, JSON/JSONC, PHP e SQL.
- Identificar limitações e melhorias necessárias.

## 3. Escopo funcional

O sistema contém páginas PHP de gestão e páginas de autenticação, que integram HTML e processamento no servidor:

| Módulo | Arquivo | Função |
|---|---|---|
| Dashboard | `dashboard.php` | Exibe indicadores gerais e alertas |
| Doações | `doacoes.php` | Registra entrada de lote ou soma quantidade a lote existente |
| Dispensação | `dispensacao.php` | Registra saída vinculada a paciente e lote |
| Estoque | `estoque.php` | Consulta lotes, quantidades, validade e situação |
| Pacientes | `pacientes.php` | Cadastra, pesquisa, edita e exclui pacientes |

O sistema utiliza páginas renderizadas no servidor. Não foi identificada uma arquitetura de API REST nem endpoints JSON no pacote.

## 4. Arquitetura da aplicação

### 4.1 Visão em camadas

**Camada de apresentação**
- HTML5 incorporado aos arquivos PHP.
- CSS específico por módulo e folha compartilhada de tema.
- JavaScript para feedback visual e alternância de tema.

**Camada de aplicação**
- PHP 8.0 ou superior.
- Recebimento de formulários `POST` e parâmetros `GET`.
- Validação básica dos campos.
- Consultas SQL e operações de escrita por PDO.
- Conversão de erros em mensagens apresentadas ao usuário.

**Camada de dados**
- MySQL.
- Tabelas relacionais com chaves primárias e estrangeiras.
- Índices e constraints.
- Stored function, stored procedure, trigger e view.

### 4.2 Fluxo geral

1. O usuário acessa uma das páginas PHP pelo navegador.
2. O PHP inclui `Conexao.php` e estabelece conexão com MySQL por PDO.
3. Em consultas, o backend busca os dados necessários e os envia ao HTML renderizado.
4. Em formulários, o navegador envia dados ao próprio arquivo por `POST` ou `GET`.
5. O PHP valida os campos e executa comandos SQL preparados.
6. Quando aplicável, o banco aplica constraints, procedure ou trigger.
7. A página apresenta os resultados ou uma mensagem de erro/sucesso.

### 4.3 Estrutura de diretórios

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

O HTML não está separado em arquivos `.html` nesse pacote: ele está incorporado às páginas `.php`.

## 5. Tecnologias utilizadas

### 5.1 HTML5

O HTML define a estrutura visual e semântica das páginas. São utilizados elementos como `header`, `nav`, `main`, `section`, `form`, `label`, `input`, `select`, `textarea` e `table`.

Os formulários usam:
- `POST` para cadastro, edição, doação, dispensação e exclusão.
- `GET` para filtros de estoque e pesquisa de pacientes.

O atributo `required` e os tipos de campo, como `date`, `number` e `email`, oferecem validação básica no navegador. Essas validações não substituem a validação no servidor.

### 5.2 CSS3

Cada página tem uma folha de estilo própria:
- `dashboard.css`
- `doacoes.css`
- `dispensacao.css`
- `estoque.css`
- `pacientes.css`

A folha `theme.css` define variáveis de cores para tema claro e escuro, estilos comuns de superfícies, campos, tabelas e botão de alternância. O layout utiliza Flexbox, CSS Grid, transições e media queries.

A identidade visual observada utiliza principalmente azul (`#174b78`), azul escuro (`#103653`), azul claro (`#eaf3fa`), vermelho (`#df3545`) e fundo cinza (`#f3f5f8`). O cabeçalho é claro, com destaque vermelho; painéis e cartões usam bordas e sombras discretas.

### 5.3 JavaScript

**`js/alerts.js`**
- `mostrarAlerta(titulo, mensagem, icone)`: apresenta um alerta.
- `confirmarAcao(titulo, mensagem)`: solicita confirmação com opção de cancelar.
- `mostrarToast(titulo, mensagem, icone)`: apresenta uma notificação temporária.
- Intercepta o envio de formulário que contém `excluir_id` e solicita confirmação antes de enviar.

**`js/theme.js`**
- Define o tema no atributo `data-theme` do elemento raiz.
- Alterna entre `light` e `dark`.
- Armazena a preferência em `localStorage` com a chave `farmacia-tema`.
- Atualiza o texto e o rótulo acessível do botão.
- Exibe toast após operações identificadas pelo parâmetro `ok=1`.

As páginas carregam SweetAlert2 por CDN antes dos scripts locais. Assim, os recursos dessa biblioteca dependem de acesso à internet.

### 5.4 JSON e JSONC

O pacote contém `.vscode/launch.json`, uma configuração de depuração para iniciar o Chrome em `http://localhost:8080`, com a raiz do workspace definida em `webRoot`.

O arquivo inclui comentários, portanto utiliza a variante JSONC (JSON com comentários), aceita em arquivos de configuração do VS Code. Não foram encontrados arquivos JSON destinados a armazenar os dados da farmácia nem endpoints que enviem ou recebam JSON. Os dados da aplicação são consultados e persistidos diretamente no MySQL.

### 5.5 PHP

O PHP executa a lógica do servidor e gera o HTML das páginas. A versão mínima indicada é PHP 8.0, pois `Conexao.php` utiliza `match`.

O acesso ao banco utiliza PDO com:
- exceções para erros (`PDO::ERRMODE_EXCEPTION`);
- retorno associativo (`PDO::FETCH_ASSOC`);
- prepared statements nativos (`PDO::ATTR_EMULATE_PREPARES = false`);
- conexão com charset `utf8mb4`.

Funções auxiliares em `Conexao.php`:
- `e($texto)`: aplica `htmlspecialchars` antes de exibir conteúdo.
- `v($campo)`: lê e remove espaços de um campo `POST`.
- `mensagem($ex)`: transforma determinados erros do banco em mensagens compreensíveis.
- `aviso($erro)`: monta avisos de erro ou sucesso.

### 5.6 MySQL

O MySQL armazena os dados e aplica parte das regras de integridade e negócio. O script `farmacia_solidaria.sql` reúne criação do banco, tabelas, índices, dados de demonstração, migração de dados, função, trigger, procedure, view, permissões e consultas.

## 6. Descrição dos módulos PHP

### 6.1 Dashboard — `dashboard.php`

Responsabilidades:
- contar medicamentos cadastrados;
- contar lotes com saldo positivo que vencem nos próximos 30 dias;
- estimar medicamentos sem lote apto;
- listar lotes com saldo zerado ou validade dentro do período de alerta;
- exibir indicadores e tabela de alertas.

A contagem de doações do mês aparece como `--`, pois a estrutura atual não registra a data de recebimento da doação. O status dos alertas é calculado pela consulta SQL da própria página.

### 6.2 Doações — `doacoes.php`

O formulário recebe:
- modo de operação;
- princípio ativo/medicamento;
- dosagem;
- código do lote;
- quantidade;
- validade;
- data de recebimento;
- doador;
- responsável;
- observações.

O backend exige campos básicos, verifica quantidade positiva e bloqueia validade anterior à data atual. A operação é executada dentro de uma transação.

No modo de novo lote, o sistema cadastra ou reutiliza o medicamento e cria o lote. No modo de lote existente, localiza o lote pelo código, princípio ativo, dosagem e validade, e soma a quantidade. Em seguida, insere uma linha na `tbl_planilha_doacoes`.

**Limitação:** o banco atual não possui colunas para doador, data de recebimento, responsável e observações. Esses valores são exibidos no formulário, mas não são persistidos.

### 6.3 Dispensação — `dispensacao.php`

A página consulta os pacientes cadastrados e os lotes presentes na view `vw_estoque_apto_entrega`, complementando a consulta com nome/princípio ativo e dosagem do medicamento.

Ao receber o formulário:
1. verifica presença de paciente, lote, quantidade e data;
2. impede data futura;
3. chama `sp_dispensar`;
4. após o retorno da procedure, atualiza a data do registro recém-criado, preservando a hora registrada.

A procedure valida quantidade, existência do lote, validade e saldo. O trigger reduz o saldo automaticamente quando a dispensação é inserida.

**Limitações:** número da receita, profissional responsável e observações não são gravados na estrutura atual. A atualização da data é uma segunda operação, separada da chamada da procedure; uma falha nessa etapa pode deixar o horário/data original no registro. A mensagem da interface menciona validação de receita, mas o backend não verifica nem persiste esse número.

### 6.4 Estoque — `estoque.php`

A página consulta os lotes associados aos medicamentos e permite filtrar por:
- princípio ativo;
- dosagem;
- código do lote;
- situação.

As situações calculadas pela consulta são:
1. `Sem estoque`, quando a quantidade é zero;
2. `Vencido`, quando a validade passou;
3. `Vence em breve`, quando a validade está dentro dos próximos 30 dias;
4. `Disponível`, nos demais casos.

Os filtros são enviados por `GET` e aplicados por prepared statement.

### 6.5 Pacientes — `pacientes.php`

A página permite:
- inserir paciente;
- pesquisar por nome, CPF ou identificação numérica;
- carregar dados para edição;
- atualizar nome, CPF e telefone;
- solicitar exclusão.

O CPF é normalizado no backend, removendo caracteres não numéricos, e deve conter 11 dígitos. A listagem usa o identificador interno formatado com zeros à esquerda.

**Limitação:** o formulário também solicita nascimento, e-mail, cartão SUS/identificação e endereço, mas a tabela atual não possui essas colunas e esses dados não são gravados. O formulário não marca o CPF como obrigatório, mas o backend exige 11 dígitos. A exclusão de pacientes referenciados por dispensações pode ser bloqueada pela chave estrangeira.

## 7. Modelo de dados

Banco: `db_farmacia_solidaria`.

### 7.1 Tabela `tbl_pacientes`

| Campo | Tipo | Regra |
|---|---|---|
| `id` | INT | Chave primária, auto incremento |
| `cpf` | CHAR(11) | Obrigatório e único |
| `nome` | VARCHAR(100) | Obrigatório |
| `telefone` | VARCHAR(15) | Opcional |

Armazena os dados básicos de identificação dos pacientes.

### 7.2 Tabela `tbl_medicamentos`

| Campo | Tipo | Regra |
|---|---|---|
| `id` | INT | Chave primária, auto incremento |
| `principio_ativo` | VARCHAR(100) | Obrigatório |
| `dosagem` | VARCHAR(30) | Obrigatório |
| `controlado` | BOOLEAN | Obrigatório, padrão `FALSE` |

Há uma restrição `UNIQUE` composta por `principio_ativo` e `dosagem`, evitando duplicidade dessa combinação no catálogo.

### 7.3 Tabela `tbl_lotes`

| Campo | Tipo | Regra |
|---|---|---|
| `id` | INT | Chave primária |
| `codigo_lote` | VARCHAR(30) | Obrigatório e único |
| `id_medicamento` | INT | Chave estrangeira para medicamento |
| `quantidade_atual` | INT | Padrão zero e `CHECK >= 0` |
| `data_validade` | DATE | Obrigatório |

Cada lote pertence a um medicamento. A tabela concentra quantidade e validade por lote.

### 7.4 Tabela `tbl_dispensacoes`

| Campo | Tipo | Regra |
|---|---|---|
| `id` | INT | Chave primária |
| `id_paciente` | INT | Chave estrangeira |
| `id_lote` | INT | Chave estrangeira |
| `quantidade_retirada` | INT | `CHECK > 0` |
| `data_hora` | DATETIME | Padrão `CURRENT_TIMESTAMP` |

Registra a saída vinculada a um paciente e a um lote.

### 7.5 Tabela `tbl_planilha_doacoes`

| Campo | Tipo |
|---|---|
| `linha` | INT, chave primária e auto incremento |
| `codigo_lote` | VARCHAR(30) |
| `principio_ativo` | VARCHAR(100) |
| `dosagem` | VARCHAR(30) |
| `controlado` | BOOLEAN |
| `quantidade` | INT |
| `data_validade` | DATE |

É uma tabela de origem/demonstração com dados repetidos, utilizada para exemplificar a migração para tabelas separadas. No backend atual também recebe uma linha quando uma doação é registrada.

### 7.6 Relacionamentos

- `tbl_medicamentos` 1:N `tbl_lotes`.
- `tbl_pacientes` 1:N `tbl_dispensacoes`.
- `tbl_lotes` 1:N `tbl_dispensacoes`.

A tabela de dispensações relaciona pacientes e lotes. As chaves estrangeiras impedem referências a registros inexistentes e protegem a integridade referencial.

### 7.7 Índices e restrições

Índices criados:
- `idx_principio_ativo` em `tbl_medicamentos(principio_ativo)`;
- `idx_data_validade` em `tbl_lotes(data_validade)`.

Restrições:
- CPF único;
- combinação princípio ativo/dosagem única;
- código de lote único;
- quantidade atual do lote não negativa;
- quantidade retirada positiva;
- chaves estrangeiras entre lotes, medicamentos, dispensações e pacientes.

## 8. Normalização e migração

O script apresenta uma planilha inicial com dados de doações em uma única estrutura. Essa tabela contém informações do medicamento e do lote juntas e pode repetir dados de um mesmo medicamento em várias linhas.

A migração separa as entidades:
- medicamentos são inseridos uma vez com `SELECT DISTINCT`;
- lotes são associados ao medicamento por `JOIN`;
- o código do lote é único;
- se o lote já existir, `ON DUPLICATE KEY UPDATE` soma a quantidade;
- pacientes e dispensações ficam em tabelas próprias, ligadas por chaves estrangeiras.

### 8.1 Primeira Forma Normal (1FN)

Os campos das tabelas relacionais armazenam valores individuais, sem listas de valores dentro de uma única coluna. A estrutura separa informações em atributos próprios, como princípio ativo, dosagem, código do lote e quantidade.

### 8.2 Segunda Forma Normal (2FN)

Nas tabelas normalizadas, as chaves primárias são simples (`id` ou `linha`), não compostas. Assim, não há dependência parcial de apenas parte de uma chave primária composta. A combinação princípio ativo/dosagem possui restrição de unicidade, mas não substitui a chave primária.

### 8.3 Terceira Forma Normal (3FN)

As informações são separadas conforme a entidade a que pertencem. Dados do medicamento ficam em `tbl_medicamentos`; dados do lote ficam em `tbl_lotes`; dados do paciente ficam em `tbl_pacientes`; e os eventos de saída ficam em `tbl_dispensacoes`. As relações são representadas por chaves estrangeiras, evitando repetir os dados descritivos do medicamento em cada dispensação.

A `tbl_planilha_doacoes` permanece como estrutura desnormalizada de origem/demonstração, não como a estrutura principal normalizada.

## 9. Objetos programáveis e regras do banco

### 9.1 Stored function — `fn_status_validade`

Recebe uma data de validade e retorna:
- `Vencido`, se a data for anterior à data atual;
- `Alerta - Vence em breve`, se estiver entre hoje e os próximos 30 dias;
- `Válido`, se estiver além do período de alerta.

A função usa `CURDATE()`, por isso foi declarada `NOT DETERMINISTIC`.

### 9.2 Trigger — `trg_dispensacao_baixa_estoque`

É executado `AFTER INSERT` em `tbl_dispensacoes`. Após uma dispensação ser inserida, subtrai `NEW.quantidade_retirada` de `tbl_lotes.quantidade_atual` no lote referenciado.

### 9.3 Stored procedure — `sp_dispensar`

Parâmetros:
- `p_id_paciente`;
- `p_id_lote`;
- `p_quantidade`.

Fluxo:
1. inicia transação;
2. localiza e bloqueia a linha do lote com `FOR UPDATE`;
3. verifica quantidade maior que zero;
4. verifica se o lote não está vencido;
5. verifica se a quantidade não supera o saldo;
6. insere a dispensação;
7. o trigger realiza a baixa do estoque;
8. confirma a transação.

A procedure utiliza handlers para lote inexistente e exceções SQL, com `ROLLBACK` e propagação de erro quando necessário.

### 9.4 View — `vw_estoque_apto_entrega`

Exibe somente lotes com `quantidade_atual > 0` e `data_validade >= CURDATE()`. A página de dispensação usa essa view para montar a lista de lotes aptos, fazendo `JOIN` com `tbl_medicamentos`.

### 9.5 Controle de acesso SQL

O script cria o usuário `voluntario` e concede:
- `SELECT` na view `vw_estoque_apto_entrega`;
- `INSERT` em `tbl_dispensacoes`;
- `EXECUTE` na procedure `sp_dispensar`.

Entretanto, o backend PHP entregue configura a conexão com o usuário `root`, não com `voluntario`. Portanto, as permissões restritas não são aplicadas automaticamente às operações feitas pela aplicação enquanto a conexão continuar usando `root`.

## 10. Consultas SQL demonstradas

O script apresenta diferentes categorias de consultas:

| Seção | Tipo | Finalidade |
|---|---|---|
| 11.4 | SELECT simples + função | Exibe lote, saldo, validade e situação |
| 11.5 | SELECT com `JOIN` | Une lote e medicamento para mostrar estoque detalhado |
| 11.6 | SELECT de agrupamento | Usa `SUM`, `GROUP BY` e `ORDER BY` para totalizar estoque por medicamento |
| 11.7 | SELECT com data | Lista lotes que vencem em até 30 dias |
| 11.8 | SELECT agregado + `LEFT JOIN` + `HAVING` | Identifica medicamentos sem saldo apto |
| 11.9 | SELECT com múltiplos JOINs | Consulta histórico de dispensações com paciente, medicamento e lote |
| 11.10 | SELECT na view | Mostra os lotes aptos disponíveis ao perfil restrito |

A migração também utiliza `SELECT DISTINCT`, e a carga de lotes utiliza `JOIN` e `ON DUPLICATE KEY UPDATE`.

## 11. Segurança, integridade e tratamento de erros

### 11.1 Recursos já presentes

- PDO com prepared statements nas operações parametrizadas.
- Escape de conteúdo com `htmlspecialchars` por meio da função `e()`.
- Constraints de unicidade, quantidade e integridade referencial.
- Transação no fluxo de doação.
- Procedure com transação, bloqueio de linha e rollback na dispensação.
- View que limita a consulta aos lotes aptos.

### 11.2 Pontos de atenção

- A versão atual inclui autenticação por sessão para proteger as páginas internas. O controle identifica o usuário autenticado, mas ainda não implementa perfis e permissões por função.
- Login, configuração inicial e logout utilizam tokens CSRF. Os demais formulários operacionais ainda devem ser avaliados quanto à proteção CSRF.
- O PHP conecta como `root`, em vez de utilizar um usuário de privilégios mínimos.
- A senha deve ficar fora do código e do repositório.
- O nome físico `Conexao.php` não corresponde ao nome em minúsculas usado nos `require`; isso pode impedir a inclusão em sistemas Linux.
- O script SQL apaga o banco existente antes de recriá-lo.
- A exclusão de paciente pode falhar se houver dispensações associadas.
- O SweetAlert2 é carregado externamente por CDN.
- O código não inclui testes automatizados de integração.

## 12. Campos de formulário não persistidos

A comparação entre formulários PHP e tabelas SQL identificou campos sem armazenamento correspondente:

| Módulo | Campos apresentados | Situação |
|---|---|---|
| Doações | Doador, data de recebimento, responsável e observações | Não existem colunas correspondentes; não são gravados |
| Dispensação | Receita, profissional responsável e observações | Não são gravados |
| Pacientes | Nascimento, e-mail, cartão SUS/identificação e endereço | Não existem colunas correspondentes; não são gravados |

A data da dispensação é enviada e aplicada em uma atualização posterior à procedure, mas essa atualização não faz parte da mesma transação da rotina de saída.

Essas diferenças devem ser resolvidas por evolução do modelo de dados e do backend ou pela retirada dos campos que não serão utilizados.

## 13. Instalação e execução

### 13.1 Pré-requisitos

- PHP 8.0 ou superior;
- extensão PDO MySQL habilitada;
- MySQL com suporte aos recursos utilizados no script;
- navegador atualizado.

### 13.2 Clonar o projeto

```bash
git clone https://github.com/MoreiraChrygor/farmacia_trabalho.git
cd farmacia_trabalho
```

### 13.3 Criar o banco

```bash
mysql -u root -p < farmacia_solidaria.sql
```

O comando deve ser executado somente após conferir o conteúdo do script. A instrução inicial `DROP DATABASE IF EXISTS` remove o banco anterior com o mesmo nome.

### 13.4 Configurar a conexão

Ajustar host, banco, usuário e senha em `Conexao.php`. Para um ambiente real, utilizar configuração externa e conta de banco com permissões mínimas.

Antes de executar em ambiente Linux, padronizar a capitalização do nome do arquivo e das referências `require`.

### 13.5 Iniciar a aplicação

```bash
php -S localhost:8080
```

Abrir `http://localhost:8080/dashboard.php`.

## 14. Verificações realizadas

Foi executada a verificação sintática do PHP (`php -l`) nos arquivos:
- `Conexao.php`;
- `dashboard.php`;
- `doacoes.php`;
- `dispensacao.php`;
- `estoque.php`;
- `pacientes.php`.

Todos passaram na verificação sintática. Essa checagem não equivale a teste funcional: não comprova a conexão ao banco, execução de procedures, comportamento dos formulários nem integração completa em navegador.

## 15. Recomendações de evolução

1. Padronizar o nome `Conexao.php` e os caminhos de inclusão.
2. Criar autenticação e autorização por perfil.
3. Implementar tokens CSRF nos formulários.
4. Utilizar usuário MySQL com privilégios mínimos e credenciais externas ao código.
5. Criar estrutura de dados para registrar doador, data de recebimento, responsável e observações das doações.
6. Criar estrutura para receita, profissional e observações da dispensação.
7. Completar a tabela de pacientes com os campos necessários ou adequar o formulário.
8. Unificar a gravação da dispensação e da data escolhida em uma única transação.
9. Corrigir a mensagem/validação do CPF para refletir o comportamento real do backend.
10. Implementar testes de integração para doação, dispensação, estoque e pacientes.
11. Avaliar exclusão lógica de pacientes para preservar o histórico.
12. Documentar rotina de backup e restauração do banco.

## 16. Considerações finais

O projeto apresenta uma arquitetura acadêmica em camadas, com interface renderizada em PHP, estilos CSS, scripts JavaScript e persistência relacional em MySQL. O banco concentra regras relevantes de integridade e controle de estoque, especialmente por meio de procedure, trigger e view.

A implementação já conecta os módulos PHP ao banco, mas ainda existem diferenças entre os campos exibidos nos formulários e os dados efetivamente armazenados, além de melhorias necessárias em segurança e configuração. A documentação registra essas condições para que o estado real do sistema seja apresentado com transparência.


---

## 17. Atualização técnica — autenticação e SQL completo

Esta seção complementa a documentação original e registra a versão do projeto que passou a incluir autenticação de usuários.

### 17.1 Componentes adicionados

- `public/login.php`: formulário de entrada e validação das credenciais.
- `public/logout.php`: encerra a sessão por solicitação `POST` validada com token CSRF.
- `public/configurar_usuario.php`: cria o primeiro usuário autorizado e bloqueia novos cadastros iniciais quando já existe uma conta.
- `app/config/Auth.php`: inicializa a sessão com parâmetros de cookie `HttpOnly`, `SameSite=Lax` e `Secure` quando HTTPS está ativo; fornece `exigirLogin()` para proteger páginas internas.
- `assets/css/login.css`: estilos das telas de autenticação.
- `database/migracao_login.sql`: cria somente a tabela de usuários em banco já existente, preservando as demais tabelas e registros.

### 17.2 Tabela `tbl_usuarios`

| Campo | Finalidade |
|---|---|
| `id` | Chave primária autoincremental. |
| `nome` | Nome de identificação do usuário. |
| `usuario` | Identificador de acesso, único. |
| `senha_hash` | Hash da senha, sem armazenar a senha original. |
| `ativo` | Habilita ou desabilita a conta; padrão `TRUE`. |
| `criado_em` | Data e hora de criação automáticas. |

A aplicação usa `password_hash()` com `PASSWORD_DEFAULT` para armazenar a senha em formato de hash e `password_verify()` para validar a senha informada. Após o login, o identificador da sessão é regenerado.

### 17.3 Fluxo de autenticação

1. O visitante abre `login.php` e informa usuário e senha.
2. O backend valida o token CSRF e consulta apenas contas com `ativo = 1`.
3. `password_verify()` compara a senha informada ao hash armazenado.
4. Se as credenciais forem válidas, a aplicação regenera o ID da sessão e grava `usuario_id` e `usuario_nome` na sessão.
5. As páginas internas chamam `exigirLogin()`; sem sessão autenticada, o visitante é redirecionado ao login.
6. O logout exige uma solicitação `POST` com token CSRF, encerra a sessão e redireciona para `login.php`.

O controle atual autentica usuários e protege as páginas internas, mas ainda não implementa perfis, permissões distintas por cargo ou trilha completa de auditoria.

### 17.4 Configuração do primeiro usuário

1. Importar o SQL completo ou, se o banco já existe e os dados devem ser preservados, executar somente `database/migracao_login.sql`.
2. Iniciar o servidor local e abrir `public/configurar_usuario.php`.
3. Informar nome, usuário e senha com no mínimo oito caracteres.
4. Após o cadastro, acessar `public/login.php`.
5. A configuração inicial bloqueia novos cadastros quando já existe uma conta. Em implantação pública, remova ou restrinja o acesso ao arquivo após o primeiro cadastro.

### 17.5 SQL completo e migração

O arquivo `database/farmacia_solidaria.sql` contém a criação integral do banco e inclui `tbl_usuarios`. Ele começa com `DROP DATABASE IF EXISTS db_farmacia_solidaria`; portanto, apaga e recria o banco com esse nome. Use-o somente em instalação nova ou quando a substituição dos dados existentes for intencional.

O arquivo `database/migracao_login.sql` executa `USE db_farmacia_solidaria` e `CREATE TABLE IF NOT EXISTS tbl_usuarios`. É a opção indicada quando o banco já existe e os dados precisam ser preservados. Não recria o banco nem substitui registros existentes.

### 17.6 Segurança e limites conhecidos

- Senhas armazenadas como hash com `PASSWORD_DEFAULT`; não inserir senhas diretamente no SQL.
- Consulta parametrizada com PDO para localizar a conta.
- Tokens CSRF no login, cadastro inicial e logout. Os formulários operacionais ainda devem ser avaliados.
- Sessão com cookies `HttpOnly` e `SameSite=Lax`; `Secure` quando HTTPS é detectado.
- As credenciais do MySQL devem permanecer fora do repositório. A aplicação deve utilizar uma conta com privilégios mínimos, não `root`.
- Não há recuperação de senha, autenticação em dois fatores, gestão de perfis ou auditoria completa.
- Em produção, utilizar HTTPS, limitar tentativas de login e restringir a rota de configuração inicial.

### 17.7 Instalação atualizada — resumo

- **Instalação nova:** importar `database/farmacia_solidaria.sql`, lembrando que o script apaga um banco anterior com o mesmo nome.
- **Banco existente:** importar apenas `database/migracao_login.sql`.
- Conferir host, banco, usuário e senha em `app/config/Conexao.php`.
- Iniciar o servidor e acessar `public/configurar_usuario.php` uma única vez.
- Depois, acessar `public/login.php` e utilizar o sistema autenticado.

### 17.8 Estado de verificação

A estrutura dos arquivos e o SQL foram inspecionados para esta atualização. Não se afirma que houve teste funcional completo com MySQL, navegador e XAMPP; a integração deve ser validada no ambiente de execução do projeto.


## Atualização do banco de dados: autenticação de usuários

O banco de dados completo do projeto continua sendo o script `farmacia_solidaria.sql`, responsável pela criação da estrutura principal da Farmácia Solidária. Para incluir o recurso de autenticação, a definição da tabela de usuários deve ser incorporada ao final do script completo, depois da criação do banco `db_farmacia_solidaria`.

A parte referente aos usuários é exatamente:

```sql
USE db_farmacia_solidaria;

CREATE TABLE IF NOT EXISTS tbl_usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    usuario VARCHAR(60) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
```

### Estrutura da tabela `tbl_usuarios`

| Campo | Tipo | Finalidade |
|---|---|---|
| `id` | INT, AUTO_INCREMENT | Identificador único do usuário e chave primária |
| `nome` | VARCHAR(100) | Nome de identificação do usuário |
| `usuario` | VARCHAR(60), UNIQUE | Nome de acesso; não permite duplicidade |
| `senha_hash` | VARCHAR(255) | Armazena o hash da senha, não a senha em texto puro |
| `ativo` | BOOLEAN | Indica se a conta está habilitada; padrão TRUE |
| `criado_em` | TIMESTAMP | Registra automaticamente a data e hora de criação |

A tabela utiliza InnoDB, conjunto de caracteres `utf8mb4` e collation `utf8mb4_unicode_ci`. A cláusula `CREATE TABLE IF NOT EXISTS` evita erro caso a tabela já exista; ela não altera a definição de uma tabela preexistente.

### Como integrar ao SQL completo

1. Abra o arquivo SQL principal do projeto.
2. Localize a criação e seleção do banco `db_farmacia_solidaria`.
3. Mantenha todas as tabelas, relacionamentos, índices, rotinas, gatilhos, visões e dados de demonstração já existentes.
4. Acrescente o bloco `CREATE TABLE IF NOT EXISTS tbl_usuarios` acima ao final do script, ou após a criação do banco.
5. Salve e execute o SQL completo no MySQL/phpMyAdmin.

**Importante:** o bloco de usuários isoladamente é uma migração, não substitui o SQL completo. O SQL principal pode conter comandos de recriação do banco (por exemplo, `DROP DATABASE`); antes de executá-lo em uma instalação que já tenha dados importantes, faça backup e confira esses comandos. A migração isolada da tabela de usuários não remove as demais tabelas nem seus registros.

### Relação com o sistema PHP

O PHP utiliza a tabela `tbl_usuarios` para localizar o nome de usuário, verificar o hash da senha e confirmar se a conta está ativa. O campo `senha_hash` deve ser preenchido por funções próprias de hash de senha, como `password_hash()`; no login, a verificação deve ocorrer com `password_verify()`. Nunca grave a senha original diretamente no banco.

O cadastro inicial deve criar ao menos um usuário ativo antes de acessar as páginas protegidas. O arquivo de configuração inicial deve ser restringido ou removido/desabilitado depois da criação da conta, para evitar cadastros não autorizados.
