<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isAuth = !empty($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? 'user';

// Получаем аватарку пользователя для шапки
$headerAvatar = null;
if ($isAuth) {
    require_once __DIR__ . '/../functions/database.php';
    $pdoHeader = getDB();
    $stmtHeaderAvatar = $pdoHeader->prepare("SELECT avatar FROM users WHERE id = ?");
    $stmtHeaderAvatar->execute([$_SESSION['user_id']]);
    $headerAvatar = $stmtHeaderAvatar->fetchColumn();
}
?>
<header class="hd">
    <div class="hd-in">
        <a href="index.php" class="logo">VideoLA</a>

        <form class="srch" action="index.php" method="get">
            <input type="text" name="q" placeholder="Поиск видео..." class="srch-in">
            <button type="submit" class="srch-btn">Найти</button>
        </form>

        <?php if ($isAuth): ?>
            <nav class="nav">
                <a href="my-videos.php" class="nav-l">Мои видео</a>
                <a href="upload.php" class="nav-l">Загрузить</a>
                <?php if ($userRole === 'admin'): ?>
                    <a href="admin.php" class="nav-l">Админка</a>
                <?php endif; ?>
            </nav>
            <div class="hd-actions">
                <div class="user-menu">
                    <button class="user-avatar-btn" id="user-menu-btn" type="button">
                        <!-- ВЫВОДИМ АВАТАРКУ В ШАПКЕ -->
                        <div class="avatar-mini">
                            <?php if ($headerAvatar && $headerAvatar !== 'default.jpg'): ?>
                                <img src="../uploads/avatars/<?= htmlspecialchars($headerAvatar) ?>" alt="Аватар">
                            <?php else: ?>
                                <span style="font-size: 14px; font-weight: bold; color: #6f0875;">
                                    <?= mb_substr($userName, 0, 1) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </button>
                    <div class="user-dropdown" id="user-dropdown">
                        <div class="dropdown-header">
                            <strong><?= htmlspecialchars($userName) ?></strong>
                            <span><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></span>
                        </div>
                        <a href="my-videos.php" class="dropdown-item">Мои видео</a>
                        <?php if ($userRole === 'admin'): ?>
                            <a href="admin.php" class="dropdown-item">Админ-панель</a>
                        <?php endif; ?>
                        <hr class="dropdown-divider">
                        <a href="logout.php" class="dropdown-item text-danger">Выйти</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="hd-actions">
                <a href="login.php" class="btn-out">Вход</a>
                <a href="register.php" class="btn-in">Регистрация</a>
            </div>
        <?php endif; ?>
    </div>
</header>