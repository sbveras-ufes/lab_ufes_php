<?php
require_once __DIR__ . '/../../dao/ConteudoDao.inc.php';
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
$dao = new ConteudoDao();
$itens = $dao->listarInfra();
$edit = $_SESSION['infra_editar'] ?? null; unset($_SESSION['infra_editar']);
?>
<main>
  <div class="d-flex align-items-center justify-content-between">
    <h2>Conteúdo Fixo – Infraestrutura</h2>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?pagina=dashboard">Voltar</a>
  </div>

  <div class="row">
    <div class="col-md-6">
      <h4><?= $edit ? 'Editar Item' : 'Adicionar Item' ?></h4>
      <form method="post" action="../../controlers/controlerConteudo.php?opcao=<?= $edit?22:20 ?>" class="row gy-2">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="col-12">
          <label class="form-label">Item</label>
          <input name="item" class="form-control" value="<?= htmlspecialchars($edit['item'] ?? '') ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label">Quantidade</label>
          <input type="number" name="quantidade" class="form-control" value="<?= (int)($edit['quantidade'] ?? 0) ?>" min="0" required>
        </div>
        <div class="col-12">
          <button class="btn btn-primary"><?= $edit ? 'Salvar' : 'Adicionar' ?></button>
          <?php if ($edit): ?><a class="btn btn-outline-secondary" href="index.php?pagina=conteudo_infra_D">Cancelar</a><?php endif; ?>
        </div>
      </form>
    </div>
    <div class="col-md-6">
      <h4>Itens</h4>
      <table class="table table-hover align-middle">
        <thead><tr><th>Item</th><th>Qtd</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
          <?php foreach ($itens as $i): ?>
            <tr>
              <td><?= htmlspecialchars($i['item']) ?></td>
              <td><?= (int)$i['quantidade'] ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-primary" href="../../controlers/controlerConteudo.php?opcao=21&id=<?= (int)$i['id'] ?>">Editar</a>
                <form class="d-inline" method="post" action="../../controlers/controlerConteudo.php?opcao=23" onsubmit="return confirm('Excluir item?');">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Excluir</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
