<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$id_user = (int)get_session_user_id();

$stmt = $mysqli->prepare("SELECT first_name, middle_name, last_name FROM users WHERE id_user = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$user_result = $stmt->get_result();
$user_data   = $user_result->fetch_assoc();
$stmt->close();
$fio = htmlspecialchars(trim($user_data['last_name'] . " " . $user_data['first_name'] . " " . $user_data['middle_name']));

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add_review'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        header("Location: account.php");
        exit();
    }

    $id_application = (int)$_POST['id_application'];
    $review = trim($_POST['review']);

    if (strlen($review) > 0 && strlen($review) <= 1000) {
        $stmt = $mysqli->prepare("SELECT id_application FROM applications
                                  WHERE id_application = ? AND id_user = ? AND id_status = 3");
        $stmt->bind_param("ii", $id_application, $id_user);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check && $check->num_rows > 0) {
            $update = $mysqli->prepare("UPDATE applications SET review = ? WHERE id_application = ?");
            $update->bind_param("si", $review, $id_application);
            $update->execute();
            $update->close();
        }
        $stmt->close();
    }
    header("Location: account.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT a.id_application, a.start_date, a.payment_method, a.review, a.id_status,
                                 t.transport_name,
                                 s.status_name
                          FROM applications a
                          JOIN transport_types t ON a.id_transport = t.id_transport
                          JOIN statuses        s ON a.id_status    = s.id_status
                          WHERE a.id_user = ?
                          ORDER BY a.id_application DESC");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$requests = $stmt->get_result();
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

    <p><strong>Ваши заявки на обучение:</strong></p>

    <?php if ($requests && $requests->num_rows > 0): ?>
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
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                                    <input type="hidden" name="id_application" value="<?= $row['id_application'] ?>">
                                    <input type="text" name="review" required maxlength="1000" placeholder="Ваш отзыв" style="padding:4px 8px;">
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
