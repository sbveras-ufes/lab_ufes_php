<?php
session_start();
require_once __DIR__ . '/../dao/MonitoriaDao.inc.php';
require_once __DIR__ . '/../utils/funcoesUteis.php';

$dao = new MonitoriaDao();
$opcao = (int)($_REQUEST['opcao'] ?? 0);

if ($opcao == 1) { // incluir
    check_csrf();
    $a = [
        'nome_monitor'=> clean_str($_POST['nome_monitor'] ?? ''),
        'sala'=> clean_str($_POST['sala'] ?? ''),
        'horario'=> clean_str($_POST['horario'] ?? ''),
        'disciplina'=> clean_str($_POST['disciplina'] ?? '')
    ];
    if (!$a['nome_monitor']||!$a['sala']||!$a['horario']||!$a['disciplina']) {
        set_flash('Preencha todos os campos.','erro');
    } else {
        $dao->inserir($a);
        set_flash('Monitoria adicionada!');
    }
    header('Location: ../views/index.php?pagina=crud_monitoria_D'); exit;
}

if ($opcao == 2) { // listar para CRUD
    $_SESSION['monitorias'] = $dao->listar();
    header('Location: ../views/index.php?pagina=crud_monitoria_D'); exit;
}

if ($opcao == 3) { // carregar edição
    $id = (int)($_GET['id'] ?? 0);
    $_SESSION['monitoria_editar'] = $dao->obter($id);
    header('Location: ../views/index.php?pagina=editar_monitoria_D'); exit;
}

if ($opcao == 5) { // atualizar
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $a = [
        'nome_monitor'=> clean_str($_POST['nome_monitor'] ?? ''),
        'sala'=> clean_str($_POST['sala'] ?? ''),
        'horario'=> clean_str($_POST['horario'] ?? ''),
        'disciplina'=> clean_str($_POST['disciplina'] ?? '')
    ];
    if (!$id || !$a['nome_monitor']||!$a['sala']||!$a['horario']||!$a['disciplina']) {
        set_flash('Preencha todos os campos.','erro');
        header('Location: ../views/index.php?pagina=crud_monitoria_D'); exit;
    }
    $dao->atualizar($id,$a);
    set_flash('Monitoria atualizada!');
    header('Location: ../views/index.php?pagina=crud_monitoria_D'); exit;
}

if ($opcao == 6) { // excluir
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) { $dao->excluir($id); set_flash('Monitoria removida.'); }
    header('Location: ../views/index.php?pagina=crud_monitoria_D'); exit;
}
