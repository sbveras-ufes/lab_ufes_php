<?php $reg = $_SESSION['info_editar'] ?? null; ?>
<main>
<h2>Editar Informação</h2>
<?php if (!$reg): ?><div class="alert alert-warning">Registro não encontrado.</div><?php else: ?>
<form method="post" action="../controlers/controlerInfo.php?opcao=5" class="row gy-2">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)$reg['id'] ?>">
  <div class="col-md-3"><input class="form-control" name="titulo" value="<?= htmlspecialchars($reg['titulo']) ?>" required></div>
  <div class="col-md-6"><input class="form-control" name="introducao" value="<?= htmlspecialchars($reg['introducao']) ?>" required></div>
  <div class="col-md-3"><input class="form-control" type="url" name="link" value="<?= htmlspecialchars($reg['link']) ?>" required></div>
  <div class="col-12 mt-2"><button class="btn btn-primary">Salvar</button> <a class="ms-2" href="index.php?pagina=crud_info_D">Cancelar</a></div>
</form>
<?php endif; ?>
</main>
