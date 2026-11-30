<?php

session_start();

require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

$pdo = getDB();
$stmt = $pdo->query (

"SELECT v.id, v.title, v.filename, v.likes, v.views, v.created_at, u.login AS author
FROM videos v
JOIN users u ON u.id = v.user_id 
WHERE v.status IN ('none', 'violation')
ORDER BY v.created_at DESC 
LIMIT 20
"

);

$videos = $stmt->fetchAll();

jsonResponse(['ok' => true, 'items' => $videos]);