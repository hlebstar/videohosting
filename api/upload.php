<?php
session_start();
require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Метод не поддерживается'], 405);
}

if (empty($_SESSION['user_id'] ?? null)) {
    jsonResponse(['error' => 'Войдите в аккаунт'], 401);
}

$title = trim($_POST['title'] ?? '');
$desc  = trim($_POST['desc'] ?? '');
$cat   = (int)($_POST['cat'] ?? 0);

if (strlen($title) < 3) {
    jsonResponse(['error' => 'Название: минимум 3 символа'], 422);
}
if ($cat < 1) {
    jsonResponse(['error' => 'Выберите категорию'], 422);
}

if (empty($_FILES['video'])) {
    jsonResponse([
        'error' => 'Файл не получен',
        'files' => array_keys($_FILES),
        'post'  => array_keys($_POST)
    ], 400);
}

$file = $_FILES['video'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(['error' => 'Код ошибки загрузки: ' . $file['error']], 400);
}

if ($file['size'] > 100 * 1024 * 1024) {
    jsonResponse(['error' => 'Максимум 100 МБ'], 422);
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if ($mime !== 'video/mp4') {
    jsonResponse(['error' => 'Только .mp4, получено: ' . $mime], 422);
}

$dir = __DIR__ . '/../uploads/videos';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$filename = uniqid('v_') . '.mp4';
$path = $dir . '/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $path)) {
    jsonResponse(['error' => 'Не удалось сохранить файл'], 500);
}

$pdo = getDB();
$stmt = $pdo->prepare(
    "INSERT INTO videos (user_id, category_id, title, description, filename)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([
    $_SESSION['user_id'],
    $cat,
    $title,
    $desc,
    $filename
]);

jsonResponse([
    'ok'  => true,
    'id'  => (int)$pdo->lastInsertId(),
    'msg' => 'Видео загружено'
], 201);