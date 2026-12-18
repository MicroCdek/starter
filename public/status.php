<?php
require __DIR__ . '/../app/init.php';

// Разрешаем только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Для изменения используйте форму в карточке.');
}

// Проверяем CSRF-токен
require_csrf();

// Получаем данные формы
$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

// Проверяем ID
if (
    !is_string($id) ||
    !ctype_digit($id) ||
    (int)$id <= 0
) {
    http_response_code(400);
    exit('Некорректный ID заявки.');
}

// Проверяем статус
$allowedStatuses = ['new', 'in_progress', 'done'];

if (
    !is_string($status) ||
    !in_array($status, $allowedStatuses, true)
) {
    http_response_code(400);
    exit('Некорректный статус.');
}

// Проверяем существование заявки
$stmt = $pdo->prepare(
    'SELECT id FROM tickets WHERE id = :id'
);
$stmt->execute([':id' => (int)$id]);

if ($stmt->fetch() === false) {
    http_response_code(404);
    exit('Заявка не найдена.');
}

// Обновляем статус
$stmt = $pdo->prepare(
    'UPDATE tickets
     SET status = :status
     WHERE id = :id'
);

$stmt->execute([
    ':status' => $status,
    ':id' => (int)$id
]);

// Возвращаемся в карточку заявки
header('Location: ticket.php?id=' . (int)$id);
exit;

