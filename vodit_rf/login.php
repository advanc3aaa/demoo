<?php
include_once "./session.php";
include_once "./db.php";

if (is_authorized()) {
    header("Location: " . (get_session_user_role() == 1 ? "admin.php" : "account.php"));
    exit();
}

$error = false;
$db_error = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $mysqli->real_escape_string($_POST['username']);
    $password = $mysqli->real_escape_string($_POST['password']);

    $result = $mysqli->query("SELECT id_user, role_id FROM users
                              WHERE username = '$username' AND password = '$password'");

    if (!$result) {
        $db_error = "Ошибка базы данных: " . $mysqli->error;
    } elseif ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        authorize($user['id_user'], $user['role_id']);
        header("Location: " . ($user['role_id'] == 1 ? "admin.php" : "account.php"));
        exit();
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Водить.РФ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>

    <form method="post">
        <h3>Вход в систему</h3>

        <?php if ($db_error): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($db_error) ?></p>
        <?php elseif ($error): ?>
            <p class="alert alert-danger">Неверный логин или пароль.</p>
        <?php endif; ?>

        <label for="username">Логин:</label>
        <input type="text" name="username" id="username" required placeholder="Введите логин"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">

        <label for="password">Пароль:</label>
        <input type="password" name="password" id="password" required placeholder="Введите пароль">

        <button type="submit" class="btn btn-primary">Войти</button>
        <p style="text-align:center; font-size:0.85em; color:#666;">
            Ещё не зарегистрированы? <a href="register.php" style="color:#1a5276;">Регистрация</a>
        </p>
    </form>
</body>
</html>
