<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$id_user = (int)get_session_user_id();

// Данные пользователя
$user_result = $mysqli->query("SELECT first_name, middle_name, last_name FROM users WHERE id_user = '$id_user'");
if (!$user_result || $user_result->num_rows == 0) {
    die("Ошибка загрузки профиля пользователя." . ($mysqli->error ? " " . $mysqli->error : ""));
}
$user_data   = $user_result->fetch_assoc();
$fio = htmlspecialchars(trim($user_data['last_name'] . " " . $user_data['first_name'] . " " . $user_data['middle_name']));

// Обработка отзыва (только при статусе "Обучение завершено" = 3)
$review_error = false;
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add_review'])) {
    $id_application = (int)$_POST['id_application'];
    $review = $mysqli->real_escape_string(trim($_POST['review']));

    $check = $mysqli->query("SELECT id_application FROM applications
                             WHERE id_application = '$id_application'
                             AND id_user = '$id_user'
                             AND id_status = 3");
    if (!$check) {
        $review_error = "Ошибка при проверке заявки: " . $mysqli->error;
    } elseif ($check->num_rows > 0) {
        $update_ok = $mysqli->query("UPDATE applications SET review = '$review'
                        WHERE id_application = '$id_application'");
        if (!$update_ok) {
            $review_error = "Ошибка при сохранении отзыва: " . $mysqli->error;
        } else {
            header("Location: account.php");
            exit();
        }
    } else {
        $review_error = "Заявка не найдена или отзыв недоступен.";
    }
}

// Все заявки пользователя
$db_list_error = false;
$requests = $mysqli->query("SELECT a.id_application, a.start_date, a.payment_method, a.review, a.id_status,
                                   t.transport_name,
                                   s.status_name
                            FROM applications a
                            JOIN transport_types t ON a.id_transport = t.id_transport
                            JOIN statuses        s ON a.id_status    = s.id_status
                            WHERE a.id_user = '$id_user'
                            ORDER BY a.id_application DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — Водить.РФ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>

    <h2>Добрый день, <?= $fio ?>!</h2>

    <?php if ($review_error): ?>
        <p class="alert alert-danger"><?= htmlspecialchars($review_error) ?></p>
    <?php endif; ?>

    <p><strong>Ваши заявки на обучение:</strong></p>

    <?php if (!$requests): ?>
        <p class="alert alert-danger">Ошибка загрузки заявок.<?= $mysqli->error ? ' ' . htmlspecialchars($mysqli->error) : '' ?></p>
    <?php elseif ($requests->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Вид транспорта</th>
                    <th>Дата начала обучения</th>
                    <th>Способ оплаты</th>
                    <th>Статус</th>
                    <th>Отзыв</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_application'] ?></td>
                        <td><?= htmlspecialchars($row['transport_name']) ?></td>
                        <td><?= ($row['start_date'] && $row['start_date'] !== '0000-00-00')
                                ? date("d.m.Y", strtotime($row['start_date'])) : '—' ?>
                        </td>
                        <td><?= htmlspecialchars($row['payment_method']) ?></td>
                        <td>
                            <span class="status-badge status-<?= $row['id_status'] ?>">
                                <?= htmlspecialchars($row['status_name']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($row['review'])): ?>
                                <?= htmlspecialchars($row['review']) ?>
                            <?php elseif ($row['id_status'] == 3): ?>
                                <form method="post" style="display:flex; gap:5px; margin:0;">
                                    <input type="hidden" name="id_application" value="<?= $row['id_application'] ?>">
                                    <input type="text" name="review" required placeholder="Ваш отзыв" style="padding:4px 8px;">
                                    <button type="submit" name="add_review" class="btn btn-small btn-primary" style="width:auto;">Отправить</button>
                                </form>
                            <?php else: ?>
                                <span style="color:#999; font-size:0.85em;">Недоступно</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>У вас ещё нет заявок на обучение.</p>
    <?php endif; ?>

    <br>
    <a href="add.php" class="btn btn-primary" style="max-width:240px; display:inline-block;">+ Записаться на обучение</a>
</body>
</html>
