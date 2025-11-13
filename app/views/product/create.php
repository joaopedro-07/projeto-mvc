<?php
// app/views/product/create.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastrar Produto</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container form-page">
    <header class="topbar">
      <h1>Novo Produto</h1>
      <a class="btn" href="index.php?controller=product&action=index">Voltar</a>
    </header>

    <form class="card form-card slide-up" method="post" enctype="multipart/form-data">
      <label>Nome
        <input type="text" name="nome" required>
      </label>

      <label>Preço (ex: 49.90)
        <input type="text" name="preco" required pattern="^\d+(\.\d{1,2})?$" title="Número, use ponto para decimal">
      </label>

      <label>Categoria
        <input type="text" name="categoria" required>
      </label>

      <label>Imagem (jpg/png/gif, ≤2MB)
        <input type="file" name="imagem" accept="image/*">
      </label>

      <div class="form-actions">
        <button class="btn primary" type="submit">Salvar</button>
        <a class="btn" href="index.php?controller=product&action=index">Cancelar</a>
      </div>
    </form>
  </div>

  <script src="assets/js/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
