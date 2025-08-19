<?php $reg = $_SESSION['monitoria_editar'] ?? null; ?>
<main>
<h2>Editar Monitoria</h2>
<?php if (!$reg): ?><div class="alert alert-warning">Registro não encontrado.</div><?php else: ?>
<form method="post" action="../controlers/controlerMonitoria.php?opcao=5" class="row gy-2">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)$reg['id'] ?>">
  <div class="col-md-3"><input class="form-control" name="nome_monitor" value="<?= htmlspecialchars($reg['nome_monitor']) ?>" required></div>
  <div class="col-md-2"><input class="form-control" name="sala" value="<?= htmlspecialchars($reg['sala']) ?>" required></div>
  <div class="col-md-3"><input class="form-control" name="horario" value="<?= htmlspecialchars($reg['horario']) ?>" required></div>
  <div class="col-md-3"><input class="form-control" name="disciplina" value="<?= htmlspecialchars($reg['disciplina']) ?>" required></div>
  <div class="col-md-1"><button class="btn btn-primary w-100">Salvar</button></div>
</form>
<p class="mt-3"><a href="index.php?pagina=crud_monitoria_D">&larr; Voltar</a></p>
<?php endif; ?>
</main>
