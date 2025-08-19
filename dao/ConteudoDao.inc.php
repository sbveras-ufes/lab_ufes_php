<?php
require_once __DIR__ . '/conexao.inc.php';

class ConteudoDao {

    /* ------------------ APRESENTAÇÃO ------------------ */
    public function obterApresentacao() {
        $pdo = (new Conexao())->getConexao();
        $pdo->exec("CREATE TABLE IF NOT EXISTS apresentacao (
            id INT PRIMARY KEY,
            titulo VARCHAR(200) NOT NULL,
            texto TEXT NOT NULL,
            horario VARCHAR(100) NOT NULL,
            mapa_iframe TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $existe = $pdo->query("SELECT COUNT(*) c FROM apresentacao WHERE id=1")->fetch()['c'];
        if (!$existe) {
            $st = $pdo->prepare("INSERT INTO apresentacao (id,titulo,texto,horario,mapa_iframe) VALUES (1,?,?,?,?)");
            $st->execute(['Bem-vindo(a)!','Texto de apresentação.','Seg–Sex 8h–18h','']);
        }
        $row = $pdo->query("SELECT * FROM apresentacao WHERE id=1")->fetch();
        return $row ?: null;
    }
    public function salvarApresentacao(array $a) {
        $pdo = (new Conexao())->getConexao();
        $st = $pdo->prepare("UPDATE apresentacao SET titulo=?, texto=?, horario=?, mapa_iframe=? WHERE id=1");
        $st->execute([$a['titulo'],$a['texto'],$a['horario'],$a['mapa_iframe']]);
    }

    /* ------------------ SALAS ------------------ */
    public function listarSalas() {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        return $pdo->query("SELECT * FROM salas ORDER BY id DESC")->fetchAll();
    }
    public function obterSala(int $id) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        $st = $pdo->prepare("SELECT * FROM salas WHERE id=?");
        $st->execute([$id]);
        return $st->fetch();
    }
    public function inserirSala(array $a) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        $st = $pdo->prepare("INSERT INTO salas (nome,descricao,equipamentos) VALUES (?,?,?)");
        $st->execute([$a['nome'],$a['descricao'],$a['equipamentos']]);
        return (int)$pdo->lastInsertId();
    }
    public function atualizarSala(int $id, array $a) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        $st = $pdo->prepare("UPDATE salas SET nome=?, descricao=?, equipamentos=? WHERE id=?");
        $st->execute([$a['nome'],$a['descricao'],$a['equipamentos'],$id]);
    }
    public function excluirSala(int $id) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        // apaga fotos
        $st = $pdo->prepare("SELECT arquivo FROM sala_fotos WHERE sala_id=?");
        $st->execute([$id]);
        foreach ($st->fetchAll() as $f) {
            $path = __DIR__ . '/../views/imagens/uploads/salas/' . $f['arquivo'];
            if (is_file($path)) @unlink($path);
        }
        $pdo->prepare("DELETE FROM sala_fotos WHERE sala_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM salas WHERE id=?")->execute([$id]);
    }
    public function fotosSala(int $sala_id) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        $st = $pdo->prepare("SELECT * FROM sala_fotos WHERE sala_id=? ORDER BY id DESC");
        $st->execute([$sala_id]);
        return $st->fetchAll();
    }
    public function adicionarFotoSala(int $sala_id, string $arquivo) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        $st = $pdo->prepare("INSERT INTO sala_fotos (sala_id,arquivo) VALUES (?,?)");
        $st->execute([$sala_id,$arquivo]);
    }
    public function excluirFotoSala(int $foto_id) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelasSalas($pdo);
        $st = $pdo->prepare("SELECT * FROM sala_fotos WHERE id=?");
        $st->execute([$foto_id]);
        if ($f = $st->fetch()) {
            $path = __DIR__ . '/../views/imagens/uploads/salas/' . $f['arquivo'];
            if (is_file($path)) @unlink($path);
            $pdo->prepare("DELETE FROM sala_fotos WHERE id=?")->execute([$foto_id]);
        }
    }
    private function criarTabelasSalas($pdo) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS salas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(120) NOT NULL,
            descricao TEXT NOT NULL,
            equipamentos TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS sala_fotos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            sala_id INT NOT NULL,
            arquivo VARCHAR(255) NOT NULL,
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_sala_fotos FOREIGN KEY (sala_id) REFERENCES salas(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    /* ------------------ INFRAESTRUTURA ------------------ */
    public function listarInfra() {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelaInfra($pdo);
        return $pdo->query("SELECT * FROM infraestrutura ORDER BY item ASC")->fetchAll();
    }
    public function obterInfra(int $id) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelaInfra($pdo);
        $st = $pdo->prepare("SELECT * FROM infraestrutura WHERE id=?");
        $st->execute([$id]);
        return $st->fetch();
    }
    public function inserirInfra(array $a) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelaInfra($pdo);
        $st = $pdo->prepare("INSERT INTO infraestrutura (item,quantidade) VALUES (?,?)");
        $st->execute([$a['item'], (int)$a['quantidade']]);
    }
    public function atualizarInfra(int $id, array $a) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelaInfra($pdo);
        $st = $pdo->prepare("UPDATE infraestrutura SET item=?, quantidade=? WHERE id=?");
        $st->execute([$a['item'], (int)$a['quantidade'], $id]);
    }
    public function excluirInfra(int $id) {
        $pdo = (new Conexao())->getConexao();
        $this->criarTabelaInfra($pdo);
        $st = $pdo->prepare("DELETE FROM infraestrutura WHERE id=?");
        $st->execute([$id]);
    }
    private function criarTabelaInfra($pdo) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS infraestrutura (
            id INT AUTO_INCREMENT PRIMARY KEY,
            item VARCHAR(140) NOT NULL,
            quantidade INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
}
