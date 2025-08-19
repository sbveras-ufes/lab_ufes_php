<?php
class Conexao {
    private $host = 'localhost';
    private $usuario = 'root';
    private $senha = '';
    private $nome_banco = 'lab_ufes';
    private $pdo = null;

    public function getConexao() {
        if ($this->pdo === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->nome_banco};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->usuario, $this->senha, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }
        return $this->pdo;
    }
}
