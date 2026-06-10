<?php
include_once "./session.php";
include_once "./db.php";

if (is_authorized()) {
    header("Location: " . (get_session_user_role() == 1 ? "admin.php" : "account.php"));
    exit();
}

$error = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = true;
    } else {
        $username = $mysqli->real_escape_string($_POST['username']);

        $stmt = $mysqli->prepare("SELECT id_user, role_id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($_POST['password'], $user['password'])) {
                authorize($user['id_user'], $user['role_id']);
                header("Location: " . ($user['role_id'] == 1 ? "admin.php" : "account.php"));
                exit();
            }
        }
        $error = true;
        $stmt->close();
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
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">

        <?php if ($error): ?>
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
