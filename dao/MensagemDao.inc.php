<?php
require_once __DIR__ . '/conexao.inc.php';
class MensagemDao {
    public function inserir($a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("INSERT INTO mensagens (nome,email,mensagem) VALUES (?,?,?)");
        $st->execute([$a['nome'],$a['email'],$a['mensagem']]);
    }
    public function listar() {
        $pdo = (new Conexao())->getConexao();
        return $pdo->query("SELECT * FROM mensagens ORDER BY id DESC")->fetchAll();
    }
}
