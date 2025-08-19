<?php
function formatarDataBR($dataIso) {
    $t = strtotime($dataIso);
    return $t ? date('d/m/Y H:i', $t) : '';
}
function csrf_token() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}
function check_csrf() {
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf_token'] ?? '')) {
        $_SESSION['flash'] = ['tipo'=>'erro','msg'=>'Token CSRF inválido.'];
        header('Location: ../views/index.php?pagina=dashboard'); exit;
    }
}
function set_flash($msg, $tipo='sucesso'){
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['tipo'=>$tipo, 'msg'=>$msg];
}
function consume_flash(){
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
function clean_str($v){ return trim(filter_var($v, FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES)); }
function clean_url($v){ $v=trim($v); return filter_var($v, FILTER_VALIDATE_URL) ? $v : ''; }
function clean_email($v){ $v=trim($v); return filter_var($v, FILTER_VALIDATE_EMAIL) ? $v : ''; }
function require_admin() {
    if (empty($_SESSION['admin'])) {
        set_flash('Faça login para acessar a área administrativa.', 'erro');
        header('Location: ../views/index.php?pagina=login_D');
        exit;
    }
}
