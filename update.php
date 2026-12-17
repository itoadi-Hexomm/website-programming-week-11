<?php
declare(strict_types=1);

require __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

$rawId = $_POST['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    http_response_code(400);
    exit('ID catatan tidak valid.');
}

$title = trim((string) ($_POST['title'] ?? ''));
$content = trim((string) ($_POST['content'] ?? ''));

$titleLength = function_exists('mb_strlen') ? mb_strlen($title, 'UTF-8') : strlen($title);

if ($title === '' || $titleLength > 150 || $content === '') {
    http_response_code(422);
    exit('Validasi gagal: judul wajib diisi (maksimal 150 karakter) dan isi wajib diisi.');
}

$checkStmt = $pdo->prepare('SELECT id FROM posts WHERE id = :id');
$checkStmt->execute([':id' => $id]);

if (!$checkStmt->fetch()) {
    http_response_code(404);
    exit('Data tidak ditemukan');
}

$updateStmt = $pdo->prepare(
    'UPDATE posts SET title = :title, content = :content WHERE id = :id'
);
$updateStmt->execute([
    ':title'   => $title,
    ':content' => $content,
    ':id'      => $id,
]);

header('Location: index.php', true, 303);
exit;
