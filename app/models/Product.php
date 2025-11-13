<?php
// app/models/Product.php
require_once __DIR__ . '/../../config/database.php';

class Product {
    private $conn;
    private $table = 'produtos';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function all() {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY criado_em DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nome, preco, categoria, imagem) VALUES (:nome, :preco, :categoria, :imagem)");
        return $stmt->execute([
            ':nome' => $data['nome'],
            ':preco' => $data['preco'],
            ':categoria' => $data['categoria'],
            ':imagem' => $data['imagem'] ?? null
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET nome = :nome, preco = :preco, categoria = :categoria";
        if (isset($data['imagem'])) {
            $sql .= ", imagem = :imagem";
        }
        $sql .= " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $params = [
            ':nome' => $data['nome'],
            ':preco' => $data['preco'],
            ':categoria' => $data['categoria'],
            ':id' => $id
        ];
        if (isset($data['imagem'])) $params[':imagem'] = $data['imagem'];
        return $stmt->execute($params);
    }

    public function delete($id) {
        // Get image filename to remove file
        $product = $this->find($id);
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $ok = $stmt->execute([':id' => $id]);
        if ($ok && !empty($product['imagem'])) {
            $f = __DIR__ . '/../../assets/img/uploads/' . $product['imagem'];
            if (file_exists($f)) @unlink($f);
        }
        return $ok;
    }
}