# Documentação — Farmácia Solidária

Esta documentação acompanha a aplicação PHP localizada em `projeto final/`.

Para informações atualizadas sobre arquitetura, instalação, migrações do banco, autenticação, persistência e validação, consulte:

- [README principal](README.md)
- [Documentação técnica](docs/Documentacao_Tecnica.md)

A aplicação utiliza PHP, PDO e MySQL. A versão atual inclui autenticação por sessão, proteção CSRF nos formulários POST, cadastro e manutenção de pacientes, registro de doações, consulta de estoque e dispensação com procedure transacional.

**Importante:** para um banco já existente, execute as migrações em ordem e uma única vez. Não reimporte o SQL principal sobre uma base com dados que deseja preservar, pois o script principal recria o banco. A execução integrada deve ser validada localmente com PHP e MySQL.
