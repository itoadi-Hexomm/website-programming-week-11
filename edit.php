<?php
declare(strict_types=1);

require __DIR__ . '/database.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$rawId = $_GET['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    http_response_code(400);
    exit('ID catatan tidak valid.');
}

$stmt = $pdo->prepare('SELECT id, title, content FROM posts WHERE id = :id');
$stmt->execute([':id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    exit('Data tidak ditemukan');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Catatan #<?= (int) $post['id'] ?></title>
</head>
<body>
  <h1>Edit Catatan</h1>

  <form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">

    <div>
      <label for="title">Judul</label><br>
      <input
        id="title"
        name="title"
        type="text"
        maxlength="150"
        value="<?= e((string) $post['title']) ?>"
        required
      >
    </div>

    <div>
      <label for="content">Isi</label><br>
      <textarea id="content" name="content" rows="5" required><?= e((string) $post['content']) ?></textarea>
    </div>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
