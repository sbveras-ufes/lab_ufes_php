<?php
require_once __DIR__ . '/../../utils/funcoesUteis.php';
require_admin();
?>
<main>
<h2>Gerenciar Monitoria</h2>
<form method="post" action="../controlers/controlerMonitoria.php?opcao=1" class="row gy-2">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="col-md-3"><input class="form-control" name="nome_monitor" placeholder="Monitor" required></div>
  <div class="col-md-2"><input class="form-control" name="sala" placeholder="Sala" required></div>
  <div class="col-md-3"><input class="form-control" name="horario" placeholder="Horário" required></div>
  <div class="col-md-3"><input class="form-control" name="disciplina" placeholder="Disciplina" required></div>
  <div class="col-md-1"><button class="btn btn-success w-100">Add</button></div>
</form>
<hr>
<?php
require_once __DIR__ . '/../../dao/MonitoriaDao.inc.php';
$dados = (new MonitoriaDao())->listar();
?>
<table class="table table-bordered align-middle">
<thead><tr><th>Monitor</th><th>Sala</th><th>Horário</th><th>Disciplina</th><th>Ações</th></tr></thead>
<tbody>
<?php foreach ($dados as $m): ?>
<tr>
  <td><?= htmlspecialchars($m['nome_monitor']) ?></td>
  <td><?= htmlspecialchars($m['sala']) ?></td>
  <td><?= htmlspecialchars($m['horario']) ?></td>
  <td><?= htmlspecialchars($m['disciplina']) ?></td>
  <td class="text-nowrap">
    <a class="btn btn-sm btn-primary" href="../controlers/controlerMonitoria.php?opcao=3&id=<?= (int)$m['id'] ?>">Editar</a>
    <form class="d-inline" method="post" action="../controlers/controlerMonitoria.php?opcao=6" onsubmit="return confirm('Excluir este registro?')">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
      <button class="btn btn-sm btn-danger">Excluir</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>
