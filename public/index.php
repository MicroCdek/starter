<?php
require __DIR__ . '/../app/init.php';

// Получаем статус из GET-параметра
$status = $_GET['status'] ?? '';

$allowedStatuses = ['new', 'in_progress', 'done'];

// Проверяем корректность статуса
if (!is_string($status)) {
    http_response_code(400);
    exit('Некорректный статус.');
}

if ($status !== '' && !in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    exit('Неизвестный статус.');
}

// Получаем заявки с учётом фильтра
if ($status === '') {
    $stmt = $pdo->query(
        'SELECT id, title, room, status
         FROM tickets
         ORDER BY id DESC'
    );
} else {
    $stmt = $pdo->prepare(
        'SELECT id, title, room, status
         FROM tickets
         WHERE status = :status
         ORDER BY id DESC'
    );

    $stmt->execute([':status' => $status]);
}

$tickets = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Заявки кабинета</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Заявки кабинета</h1>

    <nav>
        <a href="index.php">Список</a>
        <a href="create.php">Создать заявку</a>
    </nav>

    <form method="get" action="index.php">
        <label for="status">Фильтр по статусу:</label>

        <select name="status" id="status">
            <option value="" <?= $status === '' ? 'selected' : '' ?>>
                Все заявки
            </option>
            <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>
                Новые
            </option>
            <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>
                В работе
            </option>
            <option value="done" <?= $status === 'done' ? 'selected' : '' ?>>
                Выполненные
            </option>
        </select>

        <button type="submit">Применить</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Номер</th>
                <th>Тема</th>
                <th>Кабинет</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <td><?= e($ticket['id']) ?></td>
                    <td>
                        <a href="ticket.php?id=<?= e($ticket['id']) ?>">
                            <?= e($ticket['title']) ?>
                        </a>
                    </td>
                    <td><?= e($ticket['room']) ?></td>
                    <td><?= e($ticket['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
