<?php
require_once __DIR__ . '/../../dao/InfoDao.inc.php';
$dao = new InfoDao();
$dados = $dao->listar();
?>
<main>
<h2>Informações Úteis</h2>
<div class="list-group">
<?php foreach ($dados as $i): ?>
  <a class="list-group-item list-group-item-action" href="<?= htmlspecialchars($i['link']) ?>" target="_blank">
    <strong><?= htmlspecialchars($i['titulo']) ?></strong><br>
    <small><?= htmlspecialchars($i['introducao']) ?></small>
  </a>
<?php endforeach; ?>
</div>
</main>
