<?php
session_start();
require_once __DIR__ . '/../dao/SuporteDao.inc.php';
require_once __DIR__ . '/../utils/funcoesUteis.php';

$opcao = (int)($_REQUEST['opcao'] ?? 0);
$dao = new SuporteDao();

if ($opcao == 1) { // exibir form
    header('Location: ../views/index.php?pagina=suporte_D'); exit;
}

if ($opcao == 2) { // salvar solicitação
    $a = [
        'nome'=> clean_str($_POST['nome'] ?? ''),
        'matricula'=> clean_str($_POST['matricula'] ?? ''),
        'laboratorio'=> clean_str($_POST['laboratorio'] ?? ''),
        'dia'=> $_POST['dia'] ?? '',
        'horario'=> $_POST['horario'] ?? '',
        'tipo'=> clean_str($_POST['tipo'] ?? ''),
        'descricao'=> clean_str($_POST['descricao'] ?? ''),
        'protocolo'=> strtoupper(bin2hex(random_bytes(3)))
    ];
    if (!$a['nome']||!$a['matricula']||!$a['laboratorio']||!$a['dia']||!$a['horario']||!$a['tipo']||!$a['descricao']) {
        set_flash('Preencha todos os campos.','erro');
        header('Location: ../views/index.php?pagina=suporte_D'); exit;
    }
    $dao->inserir($a);
    set_flash('Solicitação registrada! Protocolo: '.$a['protocolo']);
    header('Location: ../views/index.php?pagina=acompanhar_suporte_D&protocolo='.$a['protocolo']); exit;
}

if ($opcao == 3) { // consultar por protocolo (redireciona)
    $p = clean_str($_POST['protocolo'] ?? '');
    header('Location: ../views/index.php?pagina=acompanhar_suporte_D&protocolo='.$p); exit;
}

if ($opcao == 7) { // admin altera estado
    require_admin();
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $estado = clean_str($_POST['estado'] ?? '');
    if ($id && in_array($estado,['ABERTO','EM_ANDAMENTO','EM_ATENDIMENTO','ATENDIDO','CANCELADO'])) {
        $dao->atualizarEstado($id,$estado);
        set_flash('Estado atualizado!');
    }
    header('Location: ../views/index.php?pagina=crud_suporte_D'); exit;
}
