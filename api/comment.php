<?php

require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'метод не поддерживается'], 405);
}

if (empty($_SESSION['user_id'] ?? null)){
    jsonResponse(['error' => 'войдите в акаунт'], 401);

}

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$vidroId = (int) ($data['vide_id'] ?? 0);
$text = trim($data['text'] ?? '');

if ($vidroId < 1) {
    jsonResponse(['error' => 'нету ай ай'], 422);
}

if (strlen($text) < 2) {
    jsonResponse(['error' => 'минимум 2'], 422);
}

$pdo = getDB();

$stmt = $pdo -> prepare ("SELECT id FROM  videos  WHERER id = ?");
$stmt -> execute([$vidroId]);

if (!$stmt -> fetch ()) {
    jsonResponse(['error' => 'видео не нацдено'], 404);
}

$stmt = $pdo -> prepare (

"INSERT INTO comments (viseo_id, user_id, text) VALUES (?, ?, ?)"

);

$stmt->execute([$vidroId, $_SESSION['user_id'], $text]);

jsonResponse([

'ok' => true,
'usser' => $_SESSION['user_name'],
'text' => $text

], 201);
