<?php
require_once __DIR__ . '/../../dao/SuporteDao.inc.php';
$protocolo = strtoupper(trim($_GET['protocolo'] ?? ''));
$registro = $protocolo ? (new SuporteDao())->obterPorProtocolo($protocolo) : null;
?>
<main>
<h2>Acompanhar Suporte</h2>
<form class="row gy-2" method="post" action="../controlers/controlerSuporte.php?opcao=3">
  <div class="col-md-6">
    <label class="form-label">Protocolo</label>
    <input class="form-control" name="protocolo" value="<?= htmlspecialchars($protocolo) ?>" required>
  </div>
  <div class="col-md-2 align-self-end">
    <button class="btn btn-primary">Consultar</button>
  </div>
</form>
<?php if ($protocolo): ?>
  <hr>
  <?php if ($registro): ?>
    <p><strong>Status:</strong> <?= htmlspecialchars($registro['estado']) ?></p>
    <ul>
      <li><strong>Nome:</strong> <?= htmlspecialchars($registro['nome']) ?></li>
      <li><strong>Matrícula:</strong> <?= htmlspecialchars($registro['matricula']) ?></li>
      <li><strong>Laboratório:</strong> <?= htmlspecialchars($registro['laboratorio']) ?></li>
      <li><strong>Dia/Horário:</strong> <?= htmlspecialchars($registro['dia'].' '.$registro['horario']) ?></li>
      <li><strong>Tipo:</strong> <?= htmlspecialchars($registro['tipo']) ?></li>
      <li><strong>Descrição:</strong> <?= nl2br(htmlspecialchars($registro['descricao'])) ?></li>
      <li><strong>Criado em:</strong> <?= htmlspecialchars($registro['criado_em'] ?? '') ?></li>
    </ul>
  <?php else: ?>
    <div class="alert alert-warning">Protocolo não encontrado.</div>
  <?php endif; ?>
<?php endif; ?>
</main>
