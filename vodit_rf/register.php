<?php
include_once './session.php';
include_once './db.php';

if (is_authorized()) {
    header("Location: account.php");
    exit();
}

$user_exist      = false;
$phone_incorrect = false;
$validation_error = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $validation_error = 'Ошибка безопасности. Попробуйте ещё раз.';
    } else {
        $username    = trim($_POST['username']);
        $password    = $_POST['password'];
        $last_name   = trim($_POST['last_name']);
        $first_name  = trim($_POST['first_name']);
        $middle_name = trim($_POST['middle_name']);
        $birth_date  = trim($_POST['birth_date']);
        $phone       = trim($_POST['phone']);
        $email       = trim($_POST['email']);

        // Server-side input validation
        if (!preg_match('/^[a-zA-Z0-9]{6,20}$/', $username)) {
            $validation_error = 'Логин должен содержать только латиницу и цифры (6–20 символов).';
        } elseif (strlen($password) < 8) {
            $validation_error = 'Пароль должен быть не менее 8 символов.';
        } elseif (!preg_match('/^[А-Яа-яЁё\-]+$/u', $last_name)) {
            $validation_error = 'Фамилия содержит недопустимые символы.';
        } elseif (!preg_match('/^[А-Яа-яЁё\-]+$/u', $first_name)) {
            $validation_error = 'Имя содержит недопустимые символы.';
        } elseif (!preg_match('/^[А-Яа-яЁё\-]+$/u', $middle_name)) {
            $validation_error = 'Отчество содержит недопустимые символы.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $validation_error = 'Некорректный адрес электронной почты.';
        } else {
            $phone_digits = preg_replace('/\D/', '', $phone);
            if (strlen($phone_digits) != 11) {
                $phone_incorrect = true;
            } else {
                // Check username uniqueness with prepared statement
                $stmt = $mysqli->prepare("SELECT id_user FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $check = $stmt->get_result();

                if ($check->num_rows == 0) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $insert = $mysqli->prepare(
                        "INSERT INTO users (username, password, last_name, first_name, middle_name, birth_date, phone, email, role_id)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 2)"
                    );
                    $insert->bind_param("ssssssss", $username, $hashed_password, $last_name, $first_name, $middle_name, $birth_date, $phone_digits, $email);
                    $insert->execute();
                    $insert->close();

                    header("Location: login.php");
                    exit();
                } else {
                    $user_exist = true;
                }
                $stmt->close();
            }
        }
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
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">

        <?php if ($validation_error): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($validation_error) ?></p>
        <?php endif; ?>

        <label for="username">Логин:</label>
        <input type="text" name="username" id="username" required
               pattern="^[a-zA-Z0-9]{6,20}$"
               placeholder="Только латиница и цифры (6–20 символов)"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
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
