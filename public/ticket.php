<?php require __DIR__ . '/../app/init.php';
// №68, участник A. Проверьте положительный целый id, иначе верните 400 и завершите запрос.
// Получите одну запись через подготовленный SELECT с параметром.
// Если запись не найдена, верните 404 и завершите запрос.
$ticket = null;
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
