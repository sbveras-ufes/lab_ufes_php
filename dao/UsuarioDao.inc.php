<?php
require_once __DIR__ . '/conexao.inc.php';
class UsuarioDao {
    public function autenticar($matricula, $senha) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("SELECT * FROM usuarios WHERE matricula=? AND senha=? LIMIT 1");
        $st->execute([$matricula, $senha]);
        return $st->fetch();
    }
}
