<?php
session_start();
require_once __DIR__ . '/../utils/funcoesUteis.php';
$pagina = $_GET['pagina'] ?? 'apresentacao';

include __DIR__ . '/includes/cabecalho.inc.php';

// proteção de rotas admin
function precisaLogin(){
  if (empty($_SESSION['admin'])){
    set_flash('Faça login para acessar a área administrativa.','erro');
    header('Location: index.php?pagina=login_D'); exit;
  }
}

switch ($pagina) {
  // Fixas
  case 'apresentacao_F': include __DIR__ . '/fixas/apresentacao_F.php'; break;
  case 'salas_F': include __DIR__ . '/fixas/salas_F.php'; break;
  case 'infraestrutura_F': include __DIR__ . '/fixas/infraestrutura_F.php'; break;

  // Dinâmicas públicas
  case 'monitoria_D': include __DIR__ . '/dinamicas/monitoria_D.php'; break;
  case 'info_uteis_D': include __DIR__ . '/dinamicas/info_uteis_D.php'; break;
  case 'fale_conosco_D': include __DIR__ . '/dinamicas/fale_conosco_D.php'; break;
  case 'suporte_D': include __DIR__ . '/dinamicas/suporte_D.php'; break;
  case 'login_D': include __DIR__ . '/dinamicas/login_D.php'; break;

  // Admin
  case 'dashboard': precisaLogin(); include __DIR__ . '/admin/dashboard.php'; break;
  case 'crud_monitoria_D': precisaLogin(); include __DIR__ . '/admin/crud_monitoria_D.php'; break;
  case 'editar_monitoria_D': precisaLogin(); include __DIR__ . '/admin/editar_monitoria_D.php'; break;
  case 'crud_info_D': precisaLogin(); include __DIR__ . '/admin/crud_info_D.php'; break;
  case 'editar_info_D': precisaLogin(); include __DIR__ . '/admin/editar_info_D.php'; break;
  case 'upload_imagens_D': precisaLogin(); include __DIR__ . '/admin/upload_imagens_D.php'; break;

  
  // Novas rotas públicas (dados do BD)
  case 'apresentacao': include __DIR__ . '/../views/public/apresentacao.php'; break;
  case 'salas': include __DIR__ . '/../views/public/salas.php'; break;
  case 'infraestrutura': include __DIR__ . '/../views/public/infraestrutura.php'; break;

  // Admin adicionais
  case 'crud_suporte_D': precisaLogin(); include __DIR__ . '/admin/crud_suporte_D.php'; break;
  case 'mensagens_D': precisaLogin(); include __DIR__ . '/admin/mensagens_D.php'; break;
  case 'conteudo_apresentacao_D': precisaLogin(); include __DIR__ . '/admin/conteudo_apresentacao_D.php'; break;
  case 'conteudo_salas_D': precisaLogin(); include __DIR__ . '/admin/conteudo_salas_D.php'; break;
  case 'editar_sala_D': precisaLogin(); include __DIR__ . '/admin/editar_sala_D.php'; break;
  case 'salas_fotos_D': precisaLogin(); include __DIR__ . '/admin/salas_fotos_D.php'; break;
  case 'conteudo_infra_D': precisaLogin(); include __DIR__ . '/admin/conteudo_infra_D.php'; break;

  default: echo '<div class="alert alert-warning">Página não encontrada</div>';
}

include __DIR__ . '/includes/rodape.inc.php';
