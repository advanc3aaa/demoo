<?php
include_once './session.php';
include_once './db.php';

if (is_authorized()) {
    header("Location: account.php");
    exit();
}

$user_exist      = false;
$phone_incorrect = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username    = $mysqli->real_escape_string($_POST['username']);
    $password    = $mysqli->real_escape_string($_POST['password']);
    $last_name   = $mysqli->real_escape_string($_POST['last_name']);
    $first_name  = $mysqli->real_escape_string($_POST['first_name']);
    $middle_name = $mysqli->real_escape_string($_POST['middle_name']);
    $birth_date  = $mysqli->real_escape_string($_POST['birth_date']);
    $phone       = $mysqli->real_escape_string($_POST['phone']);
    $email       = $mysqli->real_escape_string($_POST['email']);

    // Проверяем уникальность логина
    $check = $mysqli->query("SELECT id_user FROM users WHERE username = '$username'");

    if (!$check) {
        $db_error = "Ошибка при проверке логина: " . $mysqli->error;
    } elseif ($check->num_rows == 0) {
        $phone_digits = preg_replace('/\D/', '', $phone);
        if (strlen($phone_digits) == 11) {
            $insert_ok = $mysqli->query("INSERT INTO users (username, password, last_name, first_name, middle_name, birth_date, phone, email, role_id)
                            VALUES ('$username', '$password', '$last_name', '$first_name', '$middle_name', '$birth_date', '$phone_digits', '$email', 2)");
            if ($insert_ok) {
                header("Location: login.php");
                exit();
            } else {
                $db_error = "Ошибка при регистрации: " . $mysqli->error;
            }
        } else {
            $phone_incorrect = true;
        }
    } else {
        $user_exist = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Водить.РФ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>

    <form method="post">
        <h3>Регистрация аккаунта</h3>

        <label for="username">Логин:</label>
        <input type="text" name="username" id="username" required
               pattern="^[a-zA-Z0-9]{6,20}$"
               placeholder="Только латиница и цифры (6–20 символов)"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        <?php if (isset($db_error)): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($db_error) ?></p>
        <?php endif; ?>

        <?php if ($user_exist): ?>
            <p class="alert alert-danger">Пользователь с таким логином уже существует.</p>
        <?php endif; ?>

        <label for="password">Пароль:</label>
        <input type="password" name="password" id="password" required minlength="8"
               placeholder="Минимум 8 символов">

        <label for="last_name">Фамилия:</label>
        <input type="text" name="last_name" id="last_name" required
               pattern="^[А-Яа-яЁё\-]+$" placeholder="Иванов"
               value="<?= isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : '' ?>">

        <label for="first_name">Имя:</label>
        <input type="text" name="first_name" id="first_name" required
               pattern="^[А-Яа-яЁё\-]+$" placeholder="Иван"
               value="<?= isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : '' ?>">

        <label for="middle_name">Отчество:</label>
        <input type="text" name="middle_name" id="middle_name" required
               pattern="^[А-Яа-яЁё\-]+$" placeholder="Иванович"
               value="<?= isset($_POST['middle_name']) ? htmlspecialchars($_POST['middle_name']) : '' ?>">

        <label for="birth_date">Дата рождения:</label>
        <input type="date" name="birth_date" id="birth_date" required
               max="<?= date('Y-m-d', strtotime('-14 years')) ?>"
               value="<?= isset($_POST['birth_date']) ? htmlspecialchars($_POST['birth_date']) : '' ?>">

        <label for="phone">Телефон:</label>
        <input type="text" name="phone" id="phone" required
               pattern="^8\(\d{3}\)\d{3}-\d{2}-\d{2}$"
               placeholder="8(ХХХ)ХХХ-ХХ-ХХ"
               value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
        <?php if ($phone_incorrect): ?>
            <p class="alert alert-danger">Телефон должен быть в формате 8(ХХХ)ХХХ-ХХ-ХХ</p>
        <?php endif; ?>

        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required placeholder="example@mail.ru"
               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        <p style="text-align:center; font-size:0.85em; color:#666;">
            Уже есть аккаунт? <a href="login.php" style="color:#1a5276;">Войти</a>
        </p>
    </form>
</body>
</html>
