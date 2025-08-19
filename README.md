# Lab UFES (estrutura baseada em lojaweb)

## Como rodar (XAMPP)
1. Copie a pasta `lab_ufes_v3` para `htdocs`.
2. Importe o arquivo `lab_ufes.sql` no phpMyAdmin.
3. Acesse `http://localhost/lab_ufes_v3/views/index.php` (ou `public/index.php`).
4. Login admin: **matrícula:** `admin` — **senha:** `admin`.

## Estrutura (similar ao lojaweb)
- `classes/` (modelos simples `.inc.php`)
- `dao/` (acesso a dados + `conexao.inc.php`)
- `controlers/` (`controlerX.php?opcao=...` para CRUD)
- `utils/` (`funcoesUteis.php`: CSRF, flash, sanitização)
- `views/`
  - `includes/` (`cabecalho.inc.php`, `rodape.inc.php` com Bootstrap)
  - `fixas/` páginas **F** (Apresentação, Salas, Infraestrutura)
  - `dinamicas/` páginas **D** (Monitoria, Informações Úteis, Fale Conosco, Suporte, Login)
  - `admin/` (Dashboard + CRUD Monitoria/Info + Upload imagens)
  - `imagens/` (placeholders e `uploads/`)
  - `css/`, `js/`
- `public/index.php` redireciona para `views/index.php`

## Rotas/Admin
- CRUD Monitoria/Info com editar/excluir via `controlers/controlerMonitoria.php` e `controlers/controlerInfo.php`.
- Upload de imagens substitui arquivos em `views/imagens/`.
- Proteção de rotas admin no `views/index.php`.
