<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
$dao = new ConteudoDao();
$itens = $dao->listarInfra();
?>
<main>
  <h2>Infraestrutura</h2>
  <ul class="list-group">
    <?php foreach ($itens as $i): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <?= htmlspecialchars($i['item']) ?>
        <span class="badge bg-primary rounded-pill"><?= (int)$i['quantidade'] ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</main>
