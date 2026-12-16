<?php
require __DIR__ . '/../app/init.php';

$errors = [];

$values = [
    'title' => '',
    'description' => '',
    'room' => ''
];

// Обрабатываем отправку формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Проверяем CSRF-токен
    require_csrf();

    // Проверяем типы и получаем значения
    foreach (['title', 'description', 'room'] as $field) {

        if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
            $errors[] = 'Некорректные данные формы.';
            continue;
        }

        $values[$field] = trim($_POST[$field]);
    }

    // Проверяем длину введённых значений
    if (empty($errors)) {

        if (text_length($values['title']) < 1 ||
            text_length($values['title']) > 80) {
            $errors[] = 'Тема должна содержать от 1 до 80 символов.';
        }

        if (text_length($values['description']) < 1 ||
            text_length($values['description']) > 1000) {
            $errors[] = 'Описание должно содержать от 1 до 1000 символов.';
        }

        if (text_length($values['room']) < 1 ||
            text_length($values['room']) > 20) {
            $errors[] = 'Кабинет должен содержать от 1 до 20 символов.';
        }
    }

    // Если ошибок нет, сохраняем заявку
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            'INSERT INTO tickets (title, description, room)
             VALUES (:title, :description, :room)'
        );

        $stmt->execute([
            ':title' => $values['title'],
            ':description' => $values['description'],
            ':room' => $values['room']
        ]);

        // Перенаправляем на список заявок
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Создать заявку</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Создать заявку</h1>

    <?php foreach ($errors as $error): ?>
        <p role="alert"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <?= csrf_field() ?>

        <label>
            Тема
            <input
                name="title"
                maxlength="80"
                required
                value="<?= e($values['title']) ?>"
            >
        </label>

        <label>
            Кабинет
            <input
                name="room"
                maxlength="20"
                required
                value="<?= e($values['room']) ?>"
            >
        </label>

        <label>
            Описание
            <textarea
                name="description"
                maxlength="1000"
                required
            ><?= e($values['description']) ?></textarea>
        </label>

        <button type="submit">Создать</button>
    </form>

    <a href="index.php">К списку</a>
</main>
</body>
</html>
