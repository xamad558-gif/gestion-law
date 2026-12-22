<?php
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && getenv('GESTION_LAW_ENABLE_WRITES') !== '1') {
    http_response_code(403);
    exit('Учебный макет: отзывы отключены. Не вводите реальные данные.');
}
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email       = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $serviceType = mysqli_real_escape_string($conn, $_POST['service_type'] ?? '');
    $ratingRaw   = $_POST['rating'] ?? '';
    $recommend   = isset($_POST['recommend']) ? 1 : 0;
    $visitDate   = mysqli_real_escape_string($conn, $_POST['visit_date'] ?? '');
    $message     = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        header("Location: guestbook.php?error=1");
        exit;
    }

    $rating = null;
    if ($ratingRaw !== '') {
        $r = (int)$ratingRaw;
        if ($r >= 1 && $r <= 5) {
            $rating = $r;
        }
    }

    $ratingSql = $rating === null ? "NULL" : (int)$rating;

    $sql = "
        INSERT INTO guestbook_entries
            (name, email, service_type, rating, recommend, visit_date, message)
        VALUES
            (
                '$name',
                " . ($email !== '' ? "'$email'" : "NULL") . ",
                " . ($serviceType !== '' ? "'$serviceType'" : "NULL") . ",
                $ratingSql,
                $recommend,
                " . ($visitDate !== '' ? "'$visitDate'" : "NULL") . ",
                '$message'
            )
    ";

    if (mysqli_query($conn, $sql)) {
        header("Location: guestbook.php?success=1");
        exit;
    } else {

        echo "Ошибка при сохранении: " . mysqli_error($conn);
    }
} else {
    header("Location: guestbook.php");
    exit;
}
