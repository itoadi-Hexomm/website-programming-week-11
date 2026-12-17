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

$stmt = $pdo->prepare('SELECT id, title FROM posts WHERE id = :id');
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
  <title>Konfirmasi Hapus Catatan</title>
</head>
<body>
  <h1>Konfirmasi Hapus</h1>
  <p>Apakah Anda yakin ingin menghapus catatan berjudul <strong><?= e((string) $post['title']) ?></strong>?</p>

  <form action="delete.php" method="post" style="display:inline;">
    <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
    <button type="submit">Ya, hapus</button>
  </form>

  <a href="index.php">Batal</a>
</body>
</html>
