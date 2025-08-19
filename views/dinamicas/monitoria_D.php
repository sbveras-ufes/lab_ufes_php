<?php
require_once __DIR__ . '/../../dao/MonitoriaDao.inc.php';
$dao = new MonitoriaDao();
$dados = $dao->listar();
?>
<main>
<h2>Monitoria</h2>
<table class="table table-striped">
<thead><tr><th>Monitor</th><th>Sala</th><th>Horário</th><th>Disciplina</th></tr></thead>
<tbody>
<?php foreach ($dados as $m): ?>
<tr>
  <td><?= htmlspecialchars($m['nome_monitor']) ?></td>
  <td><?= htmlspecialchars($m['sala']) ?></td>
  <td><?= htmlspecialchars($m['horario']) ?></td>
  <td><?= htmlspecialchars($m['disciplina']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>
