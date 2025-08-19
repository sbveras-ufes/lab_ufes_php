<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
$dao = new ConteudoDao();
$ap = $dao->obterApresentacao();
?>
<main>
  <h2>Conteúdo Fixo – Apresentação</h2>
  <form method="post" action="../../controlers/controlerConteudo.php?opcao=1" class="row gy-2">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <div class="col-md-6">
      <label class="form-label">Título</label>
      <input name="titulo" class="form-control" value="<?= htmlspecialchars($ap['titulo'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Horário de funcionamento</label>
      <input name="horario" class="form-control" value="<?= htmlspecialchars($ap['horario'] ?? '') ?>" placeholder="Seg–Sex 8h–18h">
    </div>
    <div class="col-12">
      <label class="form-label">Texto</label>
      <textarea name="texto" class="form-control" rows="6" required><?= htmlspecialchars($ap['texto'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
      <label class="form-label">Mapa (iframe do Google Maps)</label>
      <textarea name="mapa_iframe" class="form-control" rows="3" placeholder="<iframe ...>"><?= htmlspecialchars($ap['mapa_iframe'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Salvar</button>
      <a href="index.php?pagina=dashboard" class="btn btn-outline-secondary">Voltar</a>
    </div>
  </form>
</main>
