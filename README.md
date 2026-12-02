# farmacia_trabalho

Sistema de gerenciamento de estoque para uma farmácia, desenvolvido como atividade de projeto.

## Objetivo

Organizar informações de medicamentos, lotes, doações, dispensações e pacientes, facilitando a consulta e o acompanhamento do estoque.

## Interfaces HTML

As páginas HTML estão na raiz do repositório:

| Arquivo | Classificação | Finalidade |
|---|---|---|
| `dashboard.html` | Read | Apresentar indicadores gerais e alertas de estoque |
| `doacoes.html` | Create | Registrar recebimento de doações e informações dos lotes |
| `dispensacao.html` | Create | Registrar a dispensação de medicamentos a pacientes |
| `estoque.html` | Read | Consultar medicamentos, lotes, quantidades e validade |
| `pacientes.html` | Update & Delete | Interface para cadastro, consulta e manutenção de pacientes |

## Como visualizar

1. Clone o repositório:
   ```bash
   git clone https://github.com/MoreiraChrygor/farm-cia_trabalho.git
   ```
2. Entre na pasta do projeto:
   ```bash
   cd farmacia_trabalho
   ```
3. Abra o arquivo HTML desejado em um navegador. Para navegar entre as telas, utilize o menu superior.

## Backend PHP

As páginas `dashboard.php` e `estoque.php` consultam os dados do banco por PDO. A regra de classificação de validade está centralizada em `funcoes.php`, na função `statusValidade()`, reutilizada pelas duas páginas:

- `Sem estoque`: quantidade igual ou inferior a zero.
- `Vencido`: data de validade anterior à data atual.
- `Vence em breve`: validade dentro dos próximos 30 dias.
- `Disponível`: validade superior a 30 dias.

A configuração da conexão fica em `Conexao.php` e utiliza variáveis de ambiente para evitar credenciais no código-fonte.

### Variáveis de ambiente do banco

A conexão aceita estas variáveis:

- `DB_HOST`: endereço do servidor MySQL.
- `DB_NAME`: nome do banco de dados.
- `DB_USER`: usuário do banco.
- `DB_PASSWORD`: senha do banco.

Também reconhece as variáveis padrão do serviço MySQL da Railway (`MYSQLHOST`, `MYSQLDATABASE`, `MYSQLUSER` e `MYSQLPASSWORD`) quando as variáveis `DB_*` não estiverem definidas.

Na Railway, adicione as variáveis em **Service → Variables**. Se o banco MySQL estiver no mesmo projeto, utilize as referências de variáveis disponibilizadas pela Railway para conectar o serviço PHP ao serviço MySQL. Não coloque senhas no repositório.

Para execução local, configure as variáveis `DB_*` no ambiente antes de iniciar o PHP.

## Próximas etapas sugeridas

- Integrar os formulários com as rotas PHP.
- Implementar validações no servidor e regras de negócio.
- Persistir medicamentos, lotes, doações, dispensações e pacientes no banco de dados.
- Implementar consultas e operações CRUD com dados reais.
- Validar saldo disponível e validade do lote antes da dispensação.

## Versionamento

O projeto utiliza Git para controle de versão e mensagens no padrão Conventional Commits, por exemplo:

```
feat(estoque): add inventory consultation page
docs(readme): document project interfaces
```
