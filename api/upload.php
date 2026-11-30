<?php

session_start();
require_once __DIR__ . '/.../functions/database.php';
require_once __DIR__ . '/.../functions/helpers.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    jsonResponse(['error' => 'метод не подерживавеся'], 405);

}


if($_SERVER['user_id']){
    jsonResponse(['error' => 'войдите в акаунт'], 401);
}

$title = trim($_POST['title'] ?? '');
$desc = trim($_POST['desc'] ?? '');
$cat = trim($_POST['cat'] ?? '');

if (strlen($title) < 3) {
    jsonResponse(['error' =>'название минимум 3 символа' ], 422);
}

if ($cat < 1) {
    jsonResponse(['error' =>'выберите категорию' ], 422);
}

if (empty($_FILES['video'])) {
    jsonResponse(['error' =>'выберите файл' ], 422);
}

  $file = $_FILES['video'];

  if ($file['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(['error' =>'ошибка загрузки файла' ], 400);
  }

  
  if ($file['size'] > 100 * 1024 * 1024) {
    jsonResponse(['error' =>'макс 100 мб' ], 422);
  }

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mime = finfo_file($finfo, $file['tmp_name']);
  finfo_close($finfo);

if ($mime !== 'video/mp4') {
    jsonResponse(['error' => 'Только .mp4'], 422);
}

$dir = __DIR__ .'/../uploads/videos';
if (!is_dir($dir)){
    mkdir($dir, 0755, true);
}

$filename = uniqid('v_') . 'mp4';
$path = $dir . '/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $path)){
  jsonResponse(['error' => 'не удалось сохранить файл'], 500);
}

$pdo = getDB();
$stmt = $pdo->prepare(
    "INSERT INTO videos (user_id, category_id, title, description, filename)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt -> execute([
    $_SESSION['user_id'],
    $cat,
    $title,
    $desc,
    $filename
]);  

jsonResponse([

'ok' => true,
'id' => $pdo->lastInsertId(),
'ms' => 'видео загружено',

], 201);




