<?php
// app/controllers/ProductController.php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $model;

    public function __construct() {
        $this->model = new Product();
    }

    public function index() {
        $produtos = $this->model->all();
        require __DIR__ . '/../views/product/list.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $preco = number_format((float)($_POST['preco'] ?? 0), 2, '.', '');
            $categoria = trim($_POST['categoria'] ?? '');

            $imagemNome = $this->handleUpload($_FILES['imagem'] ?? null);

            $this->model->create([
                'nome' => $nome,
                'preco' => $preco,
                'categoria' => $categoria,
                'imagem' => $imagemNome
            ]);
            header('Location: index.php?controller=product&action=index&msg=cadastrado');
            exit;
        }
        require __DIR__ . '/../views/product/create.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) header('Location: index.php?controller=product&action=index');

        $product = $this->model->find($id);
        if (!$product) header('Location: index.php?controller=product&action=index');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $preco = number_format((float)($_POST['preco'] ?? 0), 2, '.', '');
            $categoria = trim($_POST['categoria'] ?? '');

            $data = ['nome' => $nome, 'preco' => $preco, 'categoria' => $categoria];

            // Se enviar nova imagem
            $newImg = $this->handleUpload($_FILES['imagem'] ?? null);
            if ($newImg) {
                $data['imagem'] = $newImg;
            }

            $this->model->update($id, $data);
            header('Location: index.php?controller=product&action=index&msg=editado');
            exit;
        }

        require __DIR__ . '/../views/product/edit.php';
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->delete($id);
        }
        header('Location: index.php?controller=product&action=index&msg=excluido');
        exit;
    }

    private function handleUpload($file) {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK) return null;

        // Validações básicas
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) return null;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
        if (!array_key_exists($mime, $allowed)) return null;

        $ext = $allowed[$mime];
        $safeName = uniqid('p_') . '.' . $ext;
        $dest = __DIR__ . '/../../assets/img/uploads/' . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) return null;

        return $safeName;
    }
}