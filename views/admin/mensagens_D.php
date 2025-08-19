<?php
require_once __DIR__ . '/../../utils/funcoesUteis.php'; require_admin();
require_once __DIR__ . '/../../dao/MensagemDao.inc.php';
$dados = (new MensagemDao())->listar();
?>
<main>
<h2>Mensagens Recebidas</h2>
<table class="table table-striped">
  <thead><tr><th>Quando</th><th>Nome</th><th>Email</th><th>Mensagem</th></tr></thead>
  <tbody>
    <?php foreach ($dados as $m): ?>
    <tr>
      <td><?= htmlspecialchars($m['criado_em'] ?? '') ?></td>
      <td><?= htmlspecialchars($m['nome']) ?></td>
      <td><a href="mailto:<?= htmlspecialchars($m['email']) ?>"><?= htmlspecialchars($m['email']) ?></a></td>
      <td><?= nl2br(htmlspecialchars($m['mensagem'])) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</main>
