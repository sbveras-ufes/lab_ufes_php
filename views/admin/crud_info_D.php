<?php
require_once __DIR__ . '/../../utils/funcoesUteis.php';
require_admin();
?>
<main>
<h2>Gerenciar Informações Úteis</h2>
<form method="post" action="../controlers/controlerInfo.php?opcao=1" class="row gy-2">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="col-md-3"><input class="form-control" name="titulo" placeholder="Título" required></div>
  <div class="col-md-6"><input class="form-control" name="introducao" placeholder="Introdução" required></div>
  <div class="col-md-2"><input class="form-control" type="url" name="link" placeholder="https://..." required></div>
  <div class="col-md-1"><button class="btn btn-success w-100">Add</button></div>
</form>
<hr>
<?php
require_once __DIR__ . '/../../dao/InfoDao.inc.php';
$dados = (new InfoDao())->listar();
?>
<table class="table table-bordered align-middle">
<thead><tr><th>Título</th><th>Introdução</th><th>Link</th><th>Ações</th></tr></thead>
<tbody>
<?php foreach ($dados as $i): ?>
<tr>
  <td><?= htmlspecialchars($i['titulo']) ?></td>
  <td><?= htmlspecialchars($i['introducao']) ?></td>
  <td><a target="_blank" href="<?= htmlspecialchars($i['link']) ?>">Abrir</a></td>
  <td class="text-nowrap">
    <a class="btn btn-sm btn-primary" href="../controlers/controlerInfo.php?opcao=3&id=<?= (int)$i['id'] ?>">Editar</a>
    <form class="d-inline" method="post" action="../controlers/controlerInfo.php?opcao=6" onsubmit="return confirm('Excluir este registro?')">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
      <button class="btn btn-sm btn-danger">Excluir</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>
