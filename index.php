<?php
declare(strict_types=1);

require __DIR__ . "/database.php";

$stmt = $pdo->query(
    "SELECT id, title, content, created_at
     FROM posts
     ORDER BY id DESC"
);

$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Catatan</title>
</head>
<body>
  <h1>Daftar Catatan</h1>

  <form action="create.php" method="post">
    <label for="title">Judul</label>
    <input id="title" name="title" type="text" maxlength="150" required>

    <label for="content">Isi</label>
    <textarea id="content" name="content" required></textarea>

    <button type="submit">Simpan Catatan</button>
  </form>

  <?php if ($posts === []): ?>
    <p>Belum ada catatan.</p>
  <?php else: ?>
    <?php foreach ($posts as $post): ?>
    <?php $id = (int) $post['id']; ?>  
      <article>
        <h2><?= htmlspecialchars($post["title"], ENT_QUOTES, "UTF-8") ?></h2>
        <p><?= nl2br(htmlspecialchars($post["content"], ENT_QUOTES, "UTF-8")) ?></p>
        <small>Dibuat: <?= htmlspecialchars((string) $post['created_at']) ?></small>
        <div>
          <a href="edit.php?id=<?= $id ?>">Edit</a> |
          <a href="confirm-delete.php?id=<?= $id ?>">Hapus</a>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
