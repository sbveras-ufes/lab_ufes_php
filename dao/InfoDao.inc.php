<?php
require_once __DIR__ . '/conexao.inc.php';
class InfoDao {
    public function listar() {
        $pdo = (new Conexao())->getConexao();
        return $pdo->query("SELECT * FROM info_uteis ORDER BY id DESC")->fetchAll();
    }
    public function obter($id) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("SELECT * FROM info_uteis WHERE id=?");
        $st->execute([$id]);
        return $st->fetch();
    }
    public function inserir($a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("INSERT INTO info_uteis (titulo,introducao,link) VALUES (?,?,?)");
        $st->execute([$a['titulo'],$a['introducao'],$a['link']]);
    }
    public function atualizar($id,$a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("UPDATE info_uteis SET titulo=?, introducao=?, link=? WHERE id=?");
        $st->execute([$a['titulo'],$a['introducao'],$a['link'],$id]);
    }
    public function excluir($id) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("DELETE FROM info_uteis WHERE id=?");
        $st->execute([$id]);
    }
}
