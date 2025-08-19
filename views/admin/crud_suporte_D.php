<?php
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
require_once __DIR__ . '/../../dao/SuporteDao.inc.php';
$dados = (new SuporteDao())->listar();
?>
<main>
<h2>Gerenciar Suporte</h2>
<table class="table table-bordered align-middle">
<thead><tr>
  <th>Protocolo</th><th>Nome</th><th>Lab</th><th>Dia</th><th>Horário</th><th>Tipo</th><th>Estado</th><th>Ação</th>
</tr></thead>
<tbody>
<?php foreach ($dados as $r): ?>
<tr>
  <td><?= htmlspecialchars($r['protocolo']) ?></td>
  <td><?= htmlspecialchars($r['nome']) ?></td>
  <td><?= htmlspecialchars($r['laboratorio']) ?></td>
  <td><?= htmlspecialchars($r['dia']) ?></td>
  <td><?= htmlspecialchars($r['horario']) ?></td>
  <td><?= htmlspecialchars($r['tipo']) ?></td>
  <td><?= htmlspecialchars($r['estado']) ?></td>
  <td>
    <form class="d-flex gap-2" method="post" action="../controlers/controlerSuporte.php?opcao=7">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <select class="form-select" name="estado" required>
        <?php foreach (['ABERTO','EM_ANDAMENTO','EM_ATENDIMENTO','ATENDIDO','CANCELADO'] as $e): ?>
          <option <?= $e===$r['estado']?'selected':'' ?>><?= $e ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary">Salvar</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>
