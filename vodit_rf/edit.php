<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized() || get_session_user_role() != 1) {
    header("Location: login.php");
    exit();
}

$id_application = (int)($_GET['application_id'] ?? 0);

if ($id_application <= 0) {
    header("Location: admin.php");
    exit();
}

// Обработка смены статуса
$save_error = false;
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id_status = (int)$_POST['id_status'];
    $update_ok = $mysqli->query("UPDATE applications SET id_status = '$id_status'
                    WHERE id_application = '$id_application'");
    if ($update_ok) {
        header("Location: admin.php");
        exit();
    } else {
        $save_error = "Ошибка при сохранении: " . $mysqli->error;
    }
}

// Данные заявки
$app_result = $mysqli->query("SELECT a.*, t.transport_name, u.last_name, u.first_name, u.middle_name
                               FROM applications a
                               JOIN transport_types t ON a.id_transport = t.id_transport
                               JOIN users           u ON a.id_user      = u.id_user
                               WHERE a.id_application = '$id_application'");

if (!$app_result || $app_result->num_rows == 0) {
    header("Location: admin.php");
    exit();
}
$app = $app_result->fetch_assoc();

$statuses_result = $mysqli->query("SELECT * FROM statuses");
if (!$statuses_result) {
    die("Ошибка загрузки статусов: " . $mysqli->error);
}
$statuses = $statuses_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Изменение заявки — Водить.РФ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>

    <form method="post">
        <h3>Заявка #<?= $id_application ?></h3>

        <?php if ($save_error): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($save_error) ?></p>
        <?php endif; ?>

        <p><strong>Клиент:</strong>
            <?= htmlspecialchars(trim($app['last_name'] . " " . $app['first_name'] . " " . $app['middle_name'])) ?>
        </p>
        <p><strong>Вид транспорта:</strong> <?= htmlspecialchars($app['transport_name']) ?></p>
        <p><strong>Дата начала обучения:</strong>
            <?= ($app['start_date'] && $app['start_date'] !== '0000-00-00')
                ? date("d.m.Y", strtotime($app['start_date'])) : '—' ?>
        </p>
        <p><strong>Способ оплаты:</strong> <?= htmlspecialchars($app['payment_method']) ?></p>

        <label for="id_status">Статус заявки:</label>
        <select name="id_status" id="id_status" required>
            <?php foreach ($statuses as $st): ?>
                <option value="<?= $st['id_status'] ?>"
                    <?= ($st['id_status'] == $app['id_status']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($st['status_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
        <a href="admin.php" class="btn btn-secondary" style="text-align:center;">Отмена</a>
    </form>
</body>
</html>
