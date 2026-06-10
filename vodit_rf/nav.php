<?php include_once __DIR__ . "/session.php"; ?>
<nav>
    <a href="index.php" class="nav-brand">Водить.РФ</a>

    <?php if (is_authorized()): ?>
        <?php if (get_session_user_role() == 1): ?>
            <a href="admin.php">Панель администратора</a>
        <?php else: ?>
            <a href="account.php">Личный кабинет</a>
            <a href="add.php">Новая заявка</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-danger">Выход</a>
    <?php else: ?>
        <a href="register.php">Регистрация</a>
        <a href="login.php">Вход</a>
    <?php endif; ?>
</nav>
