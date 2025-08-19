<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
$dao = new ConteudoDao();
$sala_id = (int)($_GET['sala_id'] ?? 0);
$s = $dao->obterSala($sala_id);
if (!$s) { header('Location: index.php?pagina=conteudo_salas_D'); exit; }
$fotos = $dao->fotosSala($sala_id);
?>
<main>
  <div class="d-flex align-items-center justify-content-between">
    <h2>Fotos da Sala #<?= (int)$s['id'] ?> – <?= htmlspecialchars($s['nome']) ?></h2>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?pagina=conteudo_salas_D">Voltar</a>
  </div>
  <form method="post" enctype="multipart/form-data" action="../../controlers/controlerConteudo.php?opcao=30" class="row gy-2 mb-3">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="sala_id" value="<?= (int)$s['id'] ?>">
    <div class="col-md-6">
      <input type="file" name="imagem" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary">Enviar</button>
    </div>
  </form>

  <div class="row g-3">
    <?php foreach ($fotos as $f): ?>
      <div class="col-md-3">
        <div class="card">
          <img class="card-img-top" src="../imagens/uploads/salas/<?= htmlspecialchars($f['arquivo']) ?>" alt="">
          <div class="card-body d-flex justify-content-between">
            <small class="text-muted">#<?= (int)$f['id'] ?></small>
            <form method="post" action="../../controlers/controlerConteudo.php?opcao=31" onsubmit="return confirm('Remover esta imagem?');">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
              <input type="hidden" name="foto_id" value="<?= (int)$f['id'] ?>">
              <input type="hidden" name="sala_id" value="<?= (int)$s['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Excluir</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
