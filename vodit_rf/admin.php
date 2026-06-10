<?php
include_once "./auth.php";
include_once "./db.php";
include_once "./helpers.php";

require_admin();

$result = $mysqli->query("SELECT a.id_application, a.start_date, a.payment_method, a.id_status,
                                 u.last_name, u.first_name, u.middle_name,
                                 t.transport_name,
                                 s.status_name
                          FROM applications a
                          JOIN users          u ON a.id_user      = u.id_user
                          JOIN transport_types t ON a.id_transport = t.id_transport
                          JOIN statuses        s ON a.id_status    = s.id_status
                          ORDER BY a.id_application DESC");

$page_title = 'Панель администратора — Водить.РФ';
include "./header.php";
?>

    <h2>Панель администратора</h2>
    <p><strong>Все заявки на обучение:</strong></p>

    <?php if ($result && $result->num_rows > 0): ?>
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
                        <td><?= format_fio($row['last_name'], $row['first_name'], $row['middle_name']) ?></td>
                        <td><?= htmlspecialchars($row['transport_name']) ?></td>
                        <td><?= format_date($row['start_date']) ?></td>
                        <td><?= htmlspecialchars($row['payment_method']) ?></td>
                        <td><?= render_status_badge($row['id_status'], $row['status_name']) ?></td>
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

<?php include "./footer.php"; ?>
