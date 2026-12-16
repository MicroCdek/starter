<?php require __DIR__ . '/../app/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Для изменения используйте форму в карточке.');
}
require_csrf();
// №68, участник B:
// проверьте положительный целый id и статус из new, in_progress, done;
// при неправильном вводе верните 400, при неизвестной заявке 404;
// выполните UPDATE с параметрами и перенаправьте на ticket.php?id=...;
// после header('Location: ...') завершите запрос через exit.
http_response_code(501);
exit('Обработчик смены статуса пока не реализован.');
