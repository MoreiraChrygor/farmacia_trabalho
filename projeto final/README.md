# Farmácia Solidária — Projeto final

Sistema web acadêmico para cadastro de pacientes, registro de doações/lotes, consulta de estoque, dispensação e painel de acompanhamento.

## Estrutura de pastas

```text
projeto final/
├── app/
│   └── config/
│       └── Conexao.php       # conexão PDO com MySQL
├── assets/
│   ├── css/                  # folhas de estilo
│   └── js/                   # scripts JavaScript
├── database/
│   └── farmacia_solidaria.sql
├── docs/                     # documentação técnica (PDF, DOCX e MD)
├── public/                   # páginas PHP que entregam HTML ao navegador
│   ├── index.php
│   ├── dashboard.php
│   ├── pacientes.php
│   ├── doacoes.php
│   ├── estoque.php
│   └── dispensacao.php
├── README.md
└── README_DOCUMENTACAO.md
```

## Requisitos

- PHP 8.0 ou superior (o código utiliza `match`).
- MySQL 8.0 ou compatível com os recursos usados no script.
- Extensão PHP PDO e PDO MySQL habilitadas.
- Apache (por exemplo, XAMPP) ou servidor PHP equivalente.
- Acesso à internet para carregar a biblioteca SweetAlert2 pelo CDN.

## Instalação

1. Copie a pasta `projeto final` para a pasta de projetos do seu servidor local. No XAMPP, normalmente é `C:\xampp\htdocs\`.
2. Inicie Apache e MySQL.
3. Abra o phpMyAdmin, selecione a opção **Importar** e importe `database/farmacia_solidaria.sql`.
4. Confira as credenciais do MySQL. Por padrão, o projeto usa host `127.0.0.1`, banco `db_farmacia_solidaria`, usuário `root` e senha vazia.
5. Se seu MySQL usar outra senha ou usuário, configure as variáveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS`. Os valores padrão também estão documentados em `app/config/Conexao.php`.
6. Acesse `http://localhost/projeto%20final/public/`.

> **Atenção ao SQL:** o arquivo de instalação contém `DROP DATABASE IF EXISTS db_farmacia_solidaria`. Importá-lo novamente apaga e recria esse banco. Faça backup antes e não execute em um banco com dados que deseja preservar.

## Executar com o servidor embutido do PHP

Abra o terminal na pasta `projeto final` e execute:

```bash
php -S localhost:8000 -t public
```

Depois acesse `http://localhost:8000`.

## Sobre a separação HTML/PHP

As páginas foram mantidas como `.php` porque combinam HTML com consultas ao banco, processamento de formulários e exibição dinâmica de dados. Os arquivos CSS e JavaScript ficam separados em `assets/`, enquanto a conexão fica em `app/config/` e o script SQL em `database/`.

## Observações importantes

- A estrutura de pastas e os caminhos de inclusão/arquivos estáticos foram ajustados para esta organização.
- A senha não fica gravada no projeto; configure-a no ambiente ou altere o padrão local em `app/config/Conexao.php`.
- O projeto usa SweetAlert2 via CDN.
- A verificação de sintaxe PHP não substitui um teste integrado com MySQL. A aplicação depende da importação correta do banco e das credenciais válidas.
- Consulte `docs/Documentacao_Tecnica.pdf` para a documentação detalhada e os pontos de atenção identificados no código e no banco.
