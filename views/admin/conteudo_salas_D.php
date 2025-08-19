<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
$dao = new ConteudoDao();
$salas = $dao->listarSalas();
?>
<main>
  <div class="d-flex align-items-center justify-content-between">
    <h2>Conteúdo Fixo – Salas</h2>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?pagina=dashboard">Voltar</a>
  </div>
  <table class="table table-striped align-middle">
    <thead><tr><th>ID</th><th>Nome</th><th>Equipamentos</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
      <?php foreach ($salas as $s): ?>
        <tr>
          <td><?= (int)$s['id'] ?></td>
          <td><?= htmlspecialchars($s['nome']) ?></td>
          <td><?= htmlspecialchars(mb_strimwidth($s['equipamentos'],0,60,'…')) ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-primary" href="../../controlers/controlerConteudo.php?opcao=11&id=<?= (int)$s['id'] ?>">Editar</a>
            <a class="btn btn-sm btn-secondary" href="index.php?pagina=salas_fotos_D&sala_id=<?= (int)$s['id'] ?>">Fotos</a>
            <form class="d-inline" method="post" action="../../controlers/controlerConteudo.php?opcao=13" onsubmit="return confirm('Excluir sala e suas fotos?');">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <hr>
  <h3>Adicionar Nova Sala</h3>
  <form method="post" action="../../controlers/controlerConteudo.php?opcao=10" class="row gy-2">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <div class="col-md-6">
      <label class="form-label">Nome</label>
      <input name="nome" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Equipamentos (lista separada por vírgula)</label>
      <input name="equipamentos" class="form-control">
    </div>
    <div class="col-12">
      <label class="form-label">Descrição</label>
      <textarea name="descricao" class="form-control" rows="4" required></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-success">Adicionar</button>
    </div>
  </form>
</main>
