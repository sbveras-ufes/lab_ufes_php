<?php
session_start();
require_once __DIR__ . '/../dao/ConteudoDao.inc.php';
require_once __DIR__ . '/../utils/funcoesUteis.php';

$dao = new ConteudoDao();
$opcao = (int)($_REQUEST['opcao'] ?? 0);

function require_admin_local(){
  if (empty($_SESSION['admin'])) {
    set_flash('Faça login para acessar a área administrativa.','erro');
    header('Location: ../views/index.php?pagina=login_D'); exit;
  }
}

if ($opcao === 1) { // salvar apresentação
  require_admin_local(); check_csrf();
  $a = [
    'titulo' => clean_str($_POST['titulo'] ?? ''),
    'texto' => clean_str($_POST['texto'] ?? ''),
    'horario' => clean_str($_POST['horario'] ?? ''),
    'mapa_iframe' => trim($_POST['mapa_iframe'] ?? '')
  ];
  if (!$a['titulo'] || !$a['texto']) { set_flash('Preencha título e texto.','erro'); }
  else { $dao->salvarApresentacao($a); set_flash('Apresentação atualizada!'); }
  header('Location: ../views/index.php?pagina=conteudo_apresentacao_D'); exit;
}

/* ---------- SALAS ---------- */
if ($opcao === 10) { // inserir sala
  require_admin_local(); check_csrf();
  $a = [
    'nome'=> clean_str($_POST['nome'] ?? ''),
    'descricao'=> clean_str($_POST['descricao'] ?? ''),
    'equipamentos'=> clean_str($_POST['equipamentos'] ?? '')
  ];
  if (!$a['nome']||!$a['descricao']) { set_flash('Nome e descrição são obrigatórios.','erro'); }
  else { $dao->inserirSala($a); set_flash('Sala adicionada!'); }
  header('Location: ../views/index.php?pagina=conteudo_salas_D'); exit;
}
if ($opcao === 11) { // carregar edição (redirect)
  require_admin_local();
  $id = (int)($_GET['id'] ?? 0);
  $_SESSION['sala_editar'] = $dao->obterSala($id);
  header('Location: ../views/index.php?pagina=editar_sala_D'); exit;
}
if ($opcao === 12) { // atualizar sala
  require_admin_local(); check_csrf();
  $id = (int)($_POST['id'] ?? 0);
  $a = [
    'nome'=> clean_str($_POST['nome'] ?? ''),
    'descricao'=> clean_str($_POST['descricao'] ?? ''),
    'equipamentos'=> clean_str($_POST['equipamentos'] ?? '')
  ];
  if (!$id) { set_flash('Sala inválida.','erro'); }
  else { $dao->atualizarSala($id,$a); set_flash('Sala atualizada!'); }
  header('Location: ../views/index.php?pagina=conteudo_salas_D'); exit;
}
if ($opcao === 13) { // excluir sala
  require_admin_local(); check_csrf();
  $id = (int)($_POST['id'] ?? 0);
  if ($id) { $dao->excluirSala($id); set_flash('Sala excluída.'); }
  header('Location: ../views/index.php?pagina=conteudo_salas_D'); exit;
}

/* ---------- FOTOS DE SALA ---------- */
if ($opcao === 30) { // upload foto
  require_admin_local(); check_csrf();
  $sala_id = (int)($_POST['sala_id'] ?? 0);
  if ($sala_id && !empty($_FILES['imagem']['tmp_name'])) {
      $nomeOrig = $_FILES['imagem']['name'];
      $ext = strtolower(pathinfo($nomeOrig, PATHINFO_EXTENSION));
      $permitidas = ['jpg','jpeg','png','webp'];
      if (!in_array($ext,$permitidas)) {
        set_flash('Formato não suportado. Use JPG, PNG ou WEBP.','erro');
      } else {
        $novo = 'sala_' . $sala_id . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        $dest = __DIR__ . '/../views/imagens/uploads/salas/' . $novo;
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $dest)) {
          $dao->adicionarFotoSala($sala_id,$novo);
          set_flash('Imagem enviada!');
        } else {
          set_flash('Falha no upload.','erro');
        }
      }
  } else {
      set_flash('Selecione uma imagem.','erro');
  }
  header('Location: ../views/index.php?pagina=salas_fotos_D&sala_id='.$sala_id); exit;
}
if ($opcao === 31) { // excluir foto
  require_admin_local(); check_csrf();
  $foto_id = (int)($_POST['foto_id'] ?? 0);
  $sala_id = (int)($_POST['sala_id'] ?? 0);
  if ($foto_id) $dao->excluirFotoSala($foto_id);
  set_flash('Imagem removida.');
  header('Location: ../views/index.php?pagina=salas_fotos_D&sala_id='.$sala_id); exit;
}

/* ---------- INFRA ---------- */
if ($opcao === 20) { // inserir infra
  require_admin_local(); check_csrf();
  $a = [
    'item'=> clean_str($_POST['item'] ?? ''),
    'quantidade'=> (int)($_POST['quantidade'] ?? 0)
  ];
  if (!$a['item']) { set_flash('Informe o item.','erro'); }
  else { $dao->inserirInfra($a); set_flash('Item adicionado!'); }
  header('Location: ../views/index.php?pagina=conteudo_infra_D'); exit;
}
if ($opcao === 21) { // carregar edição (redirect)
  require_admin_local();
  $id = (int)($_GET['id'] ?? 0);
  $_SESSION['infra_editar'] = $dao->obterInfra($id);
  header('Location: ../views/index.php?pagina=conteudo_infra_D'); exit;
}
if ($opcao === 22) { // atualizar infra
  require_admin_local(); check_csrf();
  $id = (int)($_POST['id'] ?? 0);
  $a = [
    'item'=> clean_str($_POST['item'] ?? ''),
    'quantidade'=> (int)($_POST['quantidade'] ?? 0)
  ];
  if (!$id) { set_flash('Item inválido.','erro'); }
  else { $dao->atualizarInfra($id,$a); set_flash('Item atualizado!'); }
  header('Location: ../views/index.php?pagina=conteudo_infra_D'); exit;
}
if ($opcao === 23) { // excluir infra
  require_admin_local(); check_csrf();
  $id = (int)($_POST['id'] ?? 0);
  if ($id) { $dao->excluirInfra($id); set_flash('Item excluído.'); }
  header('Location: ../views/index.php?pagina=conteudo_infra_D'); exit;
}
