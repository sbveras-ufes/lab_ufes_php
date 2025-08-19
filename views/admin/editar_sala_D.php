<?php
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
$s = $_SESSION['sala_editar'] ?? null;
if (!$s) { header('Location: index.php?pagina=conteudo_salas_D'); exit; }
?>
<main>
  <h2>Editar Sala #<?= (int)$s['id'] ?></h2>
  <form method="post" action="../../controlers/controlerConteudo.php?opcao=12" class="row gy-2">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
    <div class="col-md-6">
      <label class="form-label">Nome</label>
      <input name="nome" class="form-control" value="<?= htmlspecialchars($s['nome']) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Equipamentos</label>
      <input name="equipamentos" class="form-control" value="<?= htmlspecialchars($s['equipamentos']) ?>">
    </div>
    <div class="col-12">
      <label class="form-label">Descrição</label>
      <textarea name="descricao" class="form-control" rows="5" required><?= htmlspecialchars($s['descricao']) ?></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Salvar</button>
      <a href="index.php?pagina=conteudo_salas_D" class="btn btn-outline-secondary">Voltar</a>
    </div>
  </form>
</main>
