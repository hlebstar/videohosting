<?php
session_start();
require_once __DIR__ . '/../functions/database.php';
$pdo = getDB();
$allVideos = $pdo->query(
    "SELECT v.id, 
    v.title, v.status, 
    u.login AS author FROM videos v 
    JOIN users u ON u.id = v.user_id 
    ORDER BY v.created_at DESC")->fetchAll();
$allUsers = $pdo->query("SELECT id, login, 
email, 
role FROM users")->fetchAll();
$allCats = $pdo->query("SELECT id, 
name FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель — VideoLA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-logo"><a href="index.php"> VideoLA</a></div>
        <div class="sidebar-user">
            <div class="sidebar-avatar"></div>
            <div><strong>admin</strong><span>Администратор</span></div>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="sidebar-link active" data-tab="videos">Видео</a>
            <a href="#" class="sidebar-link" data-tab="users">Пользователи</a>
            <a href="#" class="sidebar-link" data-tab="cats">Категории</a>
            <a href="logout.php" class="sidebar-link sidebar-exit">Выход</a>
        </nav>
    </aside>

    <div class="admin-content">
        <header class="admin-top">
            <h1 class="ttl" id="admin-title">Видео</h1>
        </header>

        <section id="tab-videos" class="tab-content">
            <div class="admin-card">
                <table class="tbl">
                    <thead><tr><th>ID</th><th>Название</th><th>Автор</th><th>Статус</th><th>Действие</th></tr></thead>
                    <tbody id="vid-table">
                        <?php foreach ($allVideos as $v): ?>
                            <tr>
                                <td><?= $v['id'] ?></td>
                                <td><?= htmlspecialchars($v['title']) ?></td>
                                <td><?= htmlspecialchars($v['author']) ?></td>
                                <td>
                                    <select class="status-sel" data-id="<?= $v['id'] ?>">
                                        <option value="none" <?= $v['status'] === 'none' ? 'selected' : '' ?>>нет ограничений</option>
                                        <option value="violation" <?= $v['status'] === 'violation' ? 'selected' : '' ?>>нарушение</option>
                                        <option value="shadow" <?= $v['status'] === 'shadow' ? 'selected' : '' ?>>теневой бан</option>
                                        <option value="ban" <?= $v['status'] === 'ban' ? 'selected' : '' ?>>бан</option>
                                    </select>
                                </td>
                                <td><button class="btn-sm btn-save">Сохранить</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-users" class="tab-content" style="display:none;">
            <div class="admin-card">
                <table class="tbl">
                    <thead><tr><th>ID</th><th>Логин</th><th>Email</th><th>Роль</th></tr></thead>
                    <tbody>
                        <?php foreach ($allUsers as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['login']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= $u['role'] === 'admin' ? 'Админ' : 'Пользователь' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-cats" class="tab-content" style="display:none;">
            <div class="admin-card">
                <table class="tbl">
                    <thead><tr><th>ID</th><th>Название</th></tr></thead>
                    <tbody>
                        <?php foreach ($allCats as $c): ?>
                            <tr><td><?= $c['id'] ?></td><td><?= htmlspecialchars($c['name']) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script src="../assets/js/admin.js"></script>
</body>
</html>