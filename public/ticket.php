<?php
require __DIR__ . '/../app/init.php';

// Получаем ID из GET-параметра
$id = $_GET['id'] ?? null;

// Проверяем, что ID является положительным целым числом
if (
    !is_string($id) ||
    !ctype_digit($id) ||
    (int)$id <= 0
) {
    http_response_code(400);
    exit('Некорректный ID заявки.');
}

// Получаем заявку из базы данных
$stmt = $pdo->prepare(
    'SELECT id, title, description, room, status, created_at
     FROM tickets
     WHERE id = :id'
);

$stmt->execute([':id' => (int)$id]);

$ticket = $stmt->fetch();

// Проверяем, существует ли заявка
if ($ticket === false) {
    http_response_code(404);
    exit('Заявка не найдена.');
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Карточка заявки</title>
<link rel="stylesheet" href="style.css"></head><body><main><h1>Карточка заявки</h1>
<?php if ($ticket): ?>
<h2><?= e($ticket['title']) ?></h2>
<p>Номер: <?= e($ticket['id']) ?>. Кабинет: <?= e($ticket['room']) ?></p>
<p><?= e($ticket['description']) ?></p><p>Создано: <?= e($ticket['created_at']) ?></p>
<p>Статус: <?= e($ticket['status']) ?></p>
<form method="post" action="status.php">
<?= csrf_field() ?><input type="hidden" name="id" value="<?= e($ticket['id']) ?>">
<label>Новый статус <select name="status"><option value="new">Новая</option>
<option value="in_progress">В работе</option><option value="done">Выполнена</option></select></label>
<button type="submit">Сохранить статус</button></form>
<?php else: ?><p>Получение карточки ещё не реализовано.</p><?php endif; ?>
<a href="index.php">К списку</a></main></body></html>
