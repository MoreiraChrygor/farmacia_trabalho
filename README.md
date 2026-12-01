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

## Estado atual

As páginas entregues representam a camada de interface HTML e incluem estilos responsivos e campos de formulário. Os dados exibidos nas tabelas e seleções são exemplos de demonstração.

**Atenção:** as interfaces ainda precisam ser conectadas ao backend PHP e ao banco de dados para realizar operações persistentes. O envio dos formulários, filtros, edição e exclusão dependem dessa integração. Não utilize os registros demonstrativos como dados reais de pacientes ou medicamentos.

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
