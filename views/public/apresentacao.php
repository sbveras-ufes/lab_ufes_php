<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
$dao = new ConteudoDao();
$ap = $dao->obterApresentacao();
?>
<main>
  <h2><?= htmlspecialchars($ap['titulo'] ?? 'Apresentação') ?></h2>
  <p class="text-muted">Horário: <?= htmlspecialchars($ap['horario'] ?? '') ?></p>
  <div class="mb-3"><?= nl2br(htmlspecialchars($ap['texto'] ?? '')) ?></div>
  <?php if (!empty($ap['mapa_iframe'])): ?>
    <div class="ratio ratio-16x9">
      <?= $ap['mapa_iframe'] ?>
    </div>
  <?php endif; ?>
</main>
