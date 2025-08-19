<?php
require_once __DIR__ . '/../../utils/funcoesUteis.php';
require_admin();
$targets = [
  'logo_ufes' => __DIR__ . '/../imagens/logo_ufes.png',
  'header'    => __DIR__ . '/../imagens/header.jpg',
  'sala1'     => __DIR__ . '/../imagens/sala1.jpg',
  'sala2'     => __DIR__ . '/../imagens/sala2.jpg',
  'sala3'     => __DIR__ . '/../imagens/sala3.jpg',
  'sala4'     => __DIR__ . '/../imagens/sala4.jpg'
];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $ok=[]; $erros=[];
  foreach ($targets as $campo=>$dest) {
    if (!empty($_FILES[$campo]['name'])) {
      $f = $_FILES[$campo];
      $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
      if (!in_array($ext,['jpg','jpeg','png'])) { $erros[]="$campo: formato inválido"; continue; }
      if ($f['size']>2*1024*1024) { $erros[]="$campo: acima de 2MB"; continue; }
      if (!move_uploaded_file($f['tmp_name'], $dest)) { $erros[]="$campo: falha ao salvar"; continue; }
      $ok[]="$campo atualizado";
    }
  }
  if ($ok) set_flash(implode(' • ',$ok));
  if ($erros) set_flash(implode(' • ',$erros),'erro');
  header('Location: index.php?pagina=upload_imagens_D'); exit;
}
?>
<main>
<h2>Upload de Imagens</h2>
<form method="post" enctype="multipart/form-data" class="row gy-2">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="col-md-6"><label class="form-label">Logo UFES</label><input type="file" name="logo_ufes" class="form-control" accept=".jpg,.jpeg,.png"></div>
  <div class="col-md-6"><label class="form-label">Imagem de Cabeçalho</label><input type="file" name="header" class="form-control" accept=".jpg,.jpeg,.png"></div>
  <div class="col-md-3"><label class="form-label">Sala 1</label><input type="file" name="sala1" class="form-control" accept=".jpg,.jpeg,.png"></div>
  <div class="col-md-3"><label class="form-label">Sala 2</label><input type="file" name="sala2" class="form-control" accept=".jpg,.jpeg,.png"></div>
  <div class="col-md-3"><label class="form-label">Sala 3</label><input type="file" name="sala3" class="form-control" accept=".jpg,.jpeg,.png"></div>
  <div class="col-md-3"><label class="form-label">Sala 4</label><input type="file" name="sala4" class="form-control" accept=".jpg,.jpeg,.png"></div>
  <div class="col-12"><button class="btn btn-primary">Enviar</button></div>
</form>
</main>
