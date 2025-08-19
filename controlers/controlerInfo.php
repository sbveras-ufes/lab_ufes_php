<?php
session_start();
require_once __DIR__ . '/../dao/InfoDao.inc.php';
require_once __DIR__ . '/../utils/funcoesUteis.php';
$dao = new InfoDao();
$opcao = (int)($_REQUEST['opcao'] ?? 0);

if ($opcao == 1) { // incluir
    check_csrf();
    $a = [
        'titulo'=> clean_str($_POST['titulo'] ?? ''),
        'introducao'=> clean_str($_POST['introducao'] ?? ''),
        'link'=> clean_url($_POST['link'] ?? '')
    ];
    if (!$a['titulo']||!$a['introducao']||!$a['link']) {
        set_flash('Preencha todos os campos corretamente.','erro');
    } else {
        $dao->inserir($a);
        set_flash('Informação adicionada!');
    }
    header('Location: ../views/index.php?pagina=crud_info_D'); exit;
}

if ($opcao == 2) { // listar crud
    $_SESSION['infos'] = $dao->listar();
    header('Location: ../views/index.php?pagina=crud_info_D'); exit;
}

if ($opcao == 3) { // carregar edição
    $id = (int)($_GET['id'] ?? 0);
    $_SESSION['info_editar'] = $dao->obter($id);
    header('Location: ../views/index.php?pagina=editar_info_D'); exit;
}

if ($opcao == 5) { // atualizar
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $a = [
        'titulo'=> clean_str($_POST['titulo'] ?? ''),
        'introducao'=> clean_str($_POST['introducao'] ?? ''),
        'link'=> clean_url($_POST['link'] ?? '')
    ];
    if (!$id || !$a['titulo']||!$a['introducao']||!$a['link']) {
        set_flash('Preencha todos os campos corretamente.','erro');
        header('Location: ../views/index.php?pagina=crud_info_D'); exit;
    }
    $dao->atualizar($id,$a);
    set_flash('Informação atualizada!');
    header('Location: ../views/index.php?pagina=crud_info_D'); exit;
}

if ($opcao == 6) { // excluir
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) { $dao->excluir($id); set_flash('Informação removida.'); }
    header('Location: ../views/index.php?pagina=crud_info_D'); exit;
}
