<?php
require_once __DIR__ . '/conexao.inc.php';
class MonitoriaDao {
    public function listar() {
        $pdo = (new Conexao())->getConexao();
        return $pdo->query("SELECT * FROM monitoria ORDER BY id DESC")->fetchAll();
    }
    public function obter($id) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("SELECT * FROM monitoria WHERE id=?");
        $st->execute([$id]);
        return $st->fetch();
    }
    public function inserir($a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("INSERT INTO monitoria (nome_monitor,sala,horario,disciplina) VALUES (?,?,?,?)");
        $st->execute([$a['nome_monitor'],$a['sala'],$a['horario'],$a['disciplina']]);
    }
    public function atualizar($id,$a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("UPDATE monitoria SET nome_monitor=?, sala=?, horario=?, disciplina=? WHERE id=?");
        $st->execute([$a['nome_monitor'],$a['sala'],$a['horario'],$a['disciplina'],$id]);
    }
    public function excluir($id) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("DELETE FROM monitoria WHERE id=?");
        $st->execute([$id]);
    }
}
