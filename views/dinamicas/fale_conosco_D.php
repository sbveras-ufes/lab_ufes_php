<?php
require_once __DIR__ . '/../../dao/MensagemDao.inc.php';
require_once __DIR__ . '/../../utils/funcoesUteis.php';
$msgOk = null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $a = [
    'nome'=> clean_str($_POST['nome'] ?? ''),
    'email'=> clean_email($_POST['email'] ?? ''),
    'mensagem'=> clean_str($_POST['mensagem'] ?? '')
  ];
  if (!$a['nome']||!$a['email']||!$a['mensagem']) {
    set_flash('Preencha todos os campos com dados válidos.','erro');
  } else {
    (new MensagemDao())->inserir($a);
    set_flash('Mensagem enviada!');
  }
  header('Location: index.php?pagina=fale_conosco_D'); exit;
}
?>
<main>
<h2>Fale Conosco</h2>
<form method="post" class="row gy-2">
  <div class="col-md-6">
    <label class="form-label">Nome</label>
    <input name="nome" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">E-mail</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="col-12">
    <label class="form-label">Mensagem</label>
    <textarea name="mensagem" class="form-control" required></textarea>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Enviar</button>
  </div>
</form>
</main>
