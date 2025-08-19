<?php
require_once __DIR__ . '/conexao.inc.php';
class SuporteDao {
    public function inserir($a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("INSERT INTO suporte
            (nome,matricula,laboratorio,dia,horario,tipo,descricao,protocolo,estado)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $st->execute([
            $a['nome'],$a['matricula'],$a['laboratorio'],$a['dia'],$a['horario'],
            $a['tipo'],$a['descricao'],$a['protocolo'],'ABERTO'
        ]);
        return $pdo->lastInsertId();
    }
    public function listar() {
        $pdo = (new Conexao())->getConexao();
        return $pdo->query("SELECT * FROM suporte ORDER BY id DESC")->fetchAll();
    }
    public function obterPorProtocolo($protocolo) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("SELECT * FROM suporte WHERE protocolo=? LIMIT 1");
        $st->execute([$protocolo]);
        return $st->fetch();
    }
    public function atualizarEstado($id,$estado) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("UPDATE suporte SET estado=? WHERE id=?");
        $st->execute([$estado,$id]);
    }
}
