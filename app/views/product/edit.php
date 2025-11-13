<?php
// app/views/product/edit.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Produto</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container form-page">
    <header class="topbar">
      <h1>Editar: <?= htmlspecialchars($product['nome']) ?></h1>
      <a class="btn" href="index.php?controller=product&action=index">Voltar</a>
    </header>

    <form class="card form-card slide-up" method="post" enctype="multipart/form-data">
      <label>Nome
        <input type="text" name="nome" required value="<?= htmlspecialchars($product['nome']) ?>">
      </label>

      <label>Preço (ex: 49.90)
        <input type="text" name="preco" required pattern="^\d+(\.\d{1,2})?$" value="<?= htmlspecialchars($product['preco']) ?>">
      </label>

      <label>Categoria
        <input type="text" name="categoria" required value="<?= htmlspecialchars($product['categoria']) ?>">
      </label>

      <label>Imagem Atual
        <div class="current-img">
          <?php if (!empty($product['imagem']) && file_exists(__DIR__ . '/../../../assets/img/uploads/' . $product['imagem'])): ?>
            <img src="assets/img/uploads/<?= htmlspecialchars($product['imagem']) ?>" alt="">
          <?php else: ?>
            <div class="placeholder">Sem imagem</div>
          <?php endif; ?>
        </div>
      </label>

      <label>Trocar imagem (opcional)
        <input type="file" name="imagem" accept="image/*">
      </label>

      <div class="form-actions">
        <button class="btn primary" type="submit">Atualizar</button>
        <a class="btn" href="index.php?controller=product&action=index">Cancelar</a>
      </div>
    </form>
  </div>

  <script src="assets/js/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
