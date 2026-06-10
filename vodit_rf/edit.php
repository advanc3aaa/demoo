<?php
include_once "./auth.php";
include_once "./db.php";
include_once "./helpers.php";

require_admin();

$id_application = (int)($_GET['application_id'] ?? 0);

if ($id_application <= 0) {
    header("Location: admin.php");
    exit();
}

// Обработка смены статуса
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id_status = (int)$_POST['id_status'];
    $mysqli->query("UPDATE applications SET id_status = '$id_status'
                    WHERE id_application = '$id_application'");
    header("Location: admin.php");
    exit();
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

$statuses = $mysqli->query("SELECT * FROM statuses")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Изменение заявки — Водить.РФ';
include "./header.php";
?>

    <form method="post">
        <h3>Заявка #<?= $id_application ?></h3>

        <p><strong>Клиент:</strong>
            <?= format_fio($app['last_name'], $app['first_name'], $app['middle_name']) ?>
        </p>
        <p><strong>Вид транспорта:</strong> <?= htmlspecialchars($app['transport_name']) ?></p>
        <p><strong>Дата начала обучения:</strong> <?= format_date($app['start_date']) ?></p>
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

<?php include "./footer.php"; ?>
