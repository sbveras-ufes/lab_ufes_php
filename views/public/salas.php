<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
$dao = new ConteudoDao();
$salas = $dao->listarSalas();
?>
<main>
  <h2>Salas</h2>
  <div class="row g-3">
    <?php foreach ($salas as $s): $fotos = $dao->fotosSala((int)$s['id']); ?>
      <div class="col-md-6">
        <div class="card h-100">
          <?php if (!empty($fotos)): ?>
            <img class="card-img-top" src="../imagens/uploads/salas/<?= htmlspecialchars($fotos[0]['arquivo']) ?>" alt="">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($s['nome']) ?></h5>
            <p class="card-text"><?= nl2br(htmlspecialchars($s['descricao'])) ?></p>
            <?php if ($s['equipamentos']): ?>
              <p><strong>Equipamentos:</strong> <?= htmlspecialchars($s['equipamentos']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
