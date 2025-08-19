<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratórios de Informática - UFES</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<div class="container-fluid">
<?php
  if (session_status() === PHP_SESSION_NONE) session_start();
  $auth = !empty($_SESSION['admin']);
?>

<!-- MENU SUPERIOR HORIZONTAL -->
<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">Lab UFES</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php?pagina=apresentacao_F">Apresentação</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?pagina=salas_F">Salas</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?pagina=suporte_D">Suporte</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?pagina=fale_conosco_D">Fale Conosco</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?pagina=login_D">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="row">
  <!-- MENU LATERAL VERTICAL -->
  <aside class="col-3">
    <div class="list-group">
      <a href="index.php?pagina=infraestrutura_F" class="list-group-item list-group-item-action">Infraestrutura</a>
      <a href="index.php?pagina=monitoria_D" class="list-group-item list-group-item-action">Monitoria</a>
      <a href="index.php?pagina=info_uteis_D" class="list-group-item list-group-item-action">Informações Úteis</a>
    </div>
  </aside>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="col-9">
