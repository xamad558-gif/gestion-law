<?php
require_once 'db.php';

$result = mysqli_query($conn, "SHOW TABLES");

if (!$result) {
    die("Ошибка запроса: " . mysqli_error($conn));
}

echo "<h2>Подключение к БД успешно!</h2>";
echo "<p>Таблицы в базе данных:</p>";
echo "<ul>";
while ($row = mysqli_fetch_row($result)) {
    echo "<li>" . htmlspecialchars($row[0]) . "</li>";
}
echo "</ul>";
