<?php
session_start();
require_once __DIR__ . '/../dao/UsuarioDao.inc.php';
require_once __DIR__ . '/../utils/funcoesUteis.php';

$opcao = (int)($_REQUEST['opcao'] ?? 0);

if ($opcao == 1) { // exibir login
    header('Location: ../views/index.php?pagina=login_D');
    exit;
}
if ($opcao == 2) { // processar login
    $mat = clean_str($_POST['matricula'] ?? '');
    $sen = $_POST['senha'] ?? '';
    $dao = new UsuarioDao();
    $u = $dao->autenticar($mat,$sen);
    if ($u) {
        $_SESSION['admin'] = $u['nome'];
        set_flash('Login realizado com sucesso!');
        header('Location: ../views/index.php?pagina=dashboard');
    } else {
        set_flash('Matrícula ou senha inválidas.','erro');
        header('Location: ../views/index.php?pagina=login_D');
    }
    exit;
}
if ($opcao == 3) { // logout
    session_destroy();
    session_start();
    set_flash('Sessão encerrada.');
    header('Location: ../views/index.php');
    exit;
}
