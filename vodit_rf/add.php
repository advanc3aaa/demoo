<?php
include_once './session.php';
include_once './db.php';

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$submit_error = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id_transport   = (int)$_POST["id_transport"];
    $start_date     = $mysqli->real_escape_string($_POST["start_date"]);
    $payment_method = $mysqli->real_escape_string($_POST["payment_method"]);
    $id_user        = (int)get_session_user_id();

    $insert_ok = $mysqli->query("INSERT INTO applications (id_user, id_transport, start_date, payment_method, id_status)
                    VALUES ('$id_user', '$id_transport', '$start_date', '$payment_method', 1)");
    if ($insert_ok) {
        header("Location: account.php");
        exit();
    } else {
        $submit_error = "Ошибка при отправке заявки: " . $mysqli->error;
    }
}

$transport_result = $mysqli->query("SELECT * FROM transport_types");
if (!$transport_result) {
    die("Ошибка загрузки видов транспорта: " . $mysqli->error);
}
$transports = $transport_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая заявка — Водить.РФ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>

    <form method="post">
        <h3>Запись на курс обучения</h3>

        <?php if ($submit_error): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($submit_error) ?></p>
        <?php endif; ?>

        <label for="id_transport">Вид транспорта:</label>
        <select name="id_transport" id="id_transport" required>
            <?php foreach ($transports as $t): ?>
                <option value="<?= $t['id_transport'] ?>"><?= htmlspecialchars($t['transport_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="start_date">Предпочтительная дата начала занятий:</label>
        <input type="date" name="start_date" id="start_date" required
               min="<?= date('Y-m-d') ?>">

        <label for="payment_method">Способ оплаты:</label>
        <select name="payment_method" id="payment_method" required>
            <option value="Наличные">Наличные</option>
            <option value="Банковская карта">Банковская карта</option>
            <option value="СБП">СБП</option>
        </select>

        <button type="submit" class="btn btn-primary">Отправить заявку</button>
        <a href="account.php" class="btn btn-secondary" style="text-align:center;">Отмена</a>
    </form>
</body>
</html>
