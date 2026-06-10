<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized() || get_session_user_role() != 1) {
    header("Location: login.php");
    exit();
}

$result = $mysqli->query("SELECT a.id_application, a.start_date, a.payment_method, a.id_status,
                                 u.last_name, u.first_name, u.middle_name,
                                 t.transport_name,
                                 s.status_name
                          FROM applications a
                          JOIN users          u ON a.id_user      = u.id_user
                          JOIN transport_types t ON a.id_transport = t.id_transport
                          JOIN statuses        s ON a.id_status    = s.id_status
                          ORDER BY a.id_application DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора — Водить.РФ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>

    <h2>Панель администратора</h2>
    <p><strong>Все заявки на обучение:</strong></p>

    <?php if (!$result): ?>
        <p class="alert alert-danger">Ошибка загрузки заявок.<?= $mysqli->error ? ' ' . htmlspecialchars($mysqli->error) : '' ?></p>
    <?php elseif ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>ФИО клиента</th>
                    <th>Вид транспорта</th>
                    <th>Дата начала обучения</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_application'] ?></td>
                        <td><?= htmlspecialchars(trim($row['last_name'] . " " . $row['first_name'] . " " . $row['middle_name'])) ?></td>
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
                            <a href="edit.php?application_id=<?= $row['id_application'] ?>">Изменить</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>В системе пока нет ни одной заявки.</p>
    <?php endif; ?>
</body>
</html>
