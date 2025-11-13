<?php
// app/views/product/list.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Produtos — Lista</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <header class="topbar">
      <h1>Produtos</h1>
      <a class="btn primary" href="index.php?controller=product&action=create">+ Novo produto</a>
    </header>

    <main>
      <div class="grid">
        <?php if (empty($produtos)): ?>
          <div class="card empty">Nenhum produto cadastrado.</div>
        <?php else: ?>
          <?php foreach ($produtos as $p): ?>
            <div class="card fade-in">
              <div class="card-img">
                <?php if (!empty($p['imagem']) && file_exists(__DIR__ . '/../../../assets/img/uploads/' . $p['imagem'])): ?>
                  <img src="assets/img/uploads/<?= htmlspecialchars($p['imagem']) ?>" alt="">
                <?php else: ?>
                  <div class="placeholder">Sem imagem</div>
                <?php endif; ?>
              </div>
              <div class="card-body">
                <h2><?= htmlspecialchars($p['nome']) ?></h2>
                <p class="price">R$ <?= number_format($p['preco'], 2, ',', '.') ?></p>
                <p class="cat"><?= htmlspecialchars($p['categoria']) ?></p>
                <div class="actions">
                  <a class="btn" href="index.php?controller=product&action=edit&id=<?= $p['id'] ?>">Editar</a>
                  <a class="btn danger" href="index.php?controller=product&action=delete&id=<?= $p['id'] ?>" onclick="return confirmDelete()">Excluir</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>
  </div>

  <script src="assets/js/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
