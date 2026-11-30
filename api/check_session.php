<?php

session_start();

header('Content-type: application/json');
echo json_encode([

'user_id' => $_SESSION['user_id'] ?? null,
'user_name' => $_SESSION['user_name'] ?? null,
'all' => $_SESSION

], JSON_UNESCAPED_UNICODE);