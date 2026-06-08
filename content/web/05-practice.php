<?php return ['title' => '🔨 Практика: Форма обратной связи', 'content' => <<<'HTML'
<h1>🔨 Практика: Форма обратной связи</h1>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Создай файл <code>contact.php</code> — форму обратной связи с:</p>
    <ol>
        <li>Полями: имя, email, тема, сообщение</li>
        <li>Валидацией всех полей на сервере</li>
        <li>PRG паттерн (redirect после успешной отправки)</li>
        <li>Flash-сообщение об успехе</li>
        <li>Сохранение старых значений формы при ошибке</li>
        <li>Отправка письма через PHP mail() или PHPMailer (бонус)</li>
    </ol>
</div>

<h2>Готовое решение</h2>

<pre><code class="language-php">&lt;?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old']    ?? [];
$flash  = $_SESSION['flash']  ?? null;
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if (strlen($name) < 2)                              $errors['name']    = "Минимум 2 символа";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors['email']   = "Неверный email";
    if (strlen($subject) < 3)                           $errors['subject'] = "Минимум 3 символа";
    if (strlen($message) < 10)                          $errors['message'] = "Минимум 10 символов";

    if (empty($errors)) {
        // Отправка письма через mail()
        $to      = "admin@myblog.ru";
        $headers = "From: $email\r\nContent-Type: text/plain; charset=utf-8";
        mail($to, $subject, "От: $name\n\n$message", $headers);

        $_SESSION['flash'] = "Сообщение отправлено! Мы свяжемся с вами в течение 24 часов.";
        header('Location: /contact.php');
        exit;
    }

    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $_POST;
    header('Location: /contact.php');
    exit;
}
?&gt;
&lt;!DOCTYPE html&gt;
&lt;html lang="ru"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;Обратная связь&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
&lt;div style="max-width:500px; margin:40px auto;"&gt;
    &lt;h1&gt;Обратная связь&lt;/h1&gt;

    &lt;?php if ($flash): ?&gt;
        &lt;div style="background:#dcfce7; padding:12px; border-radius:6px; margin-bottom:16px;"&gt;
            &lt;?= htmlspecialchars($flash) ?&gt;
        &lt;/div&gt;
    &lt;?php endif; ?&gt;

    &lt;form method="POST"&gt;
        &lt;div style="margin-bottom:12px;"&gt;
            &lt;label&gt;Имя:&lt;/label&gt;&lt;br&gt;
            &lt;input type="text" name="name"
                   value="&lt;?= htmlspecialchars($old['name'] ?? '') ?&gt;" style="width:100%;padding:8px;"&gt;
            &lt;?php if (isset($errors['name'])): ?&gt;
                &lt;span style="color:red;"&gt;&lt;?= $errors['name'] ?&gt;&lt;/span&gt;
            &lt;?php endif; ?&gt;
        &lt;/div&gt;

        &lt;div style="margin-bottom:12px;"&gt;
            &lt;label&gt;Email:&lt;/label&gt;&lt;br&gt;
            &lt;input type="email" name="email"
                   value="&lt;?= htmlspecialchars($old['email'] ?? '') ?&gt;" style="width:100%;padding:8px;"&gt;
            &lt;?php if (isset($errors['email'])): ?&gt;
                &lt;span style="color:red;"&gt;&lt;?= $errors['email'] ?&gt;&lt;/span&gt;
            &lt;?php endif; ?&gt;
        &lt;/div&gt;

        &lt;div style="margin-bottom:12px;"&gt;
            &lt;label&gt;Тема:&lt;/label&gt;&lt;br&gt;
            &lt;input type="text" name="subject"
                   value="&lt;?= htmlspecialchars($old['subject'] ?? '') ?&gt;" style="width:100%;padding:8px;"&gt;
            &lt;?php if (isset($errors['subject'])): ?&gt;
                &lt;span style="color:red;"&gt;&lt;?= $errors['subject'] ?&gt;&lt;/span&gt;
            &lt;?php endif; ?&gt;
        &lt;/div&gt;

        &lt;div style="margin-bottom:12px;"&gt;
            &lt;label&gt;Сообщение:&lt;/label&gt;&lt;br&gt;
            &lt;textarea name="message" rows="5" style="width:100%;padding:8px;"&gt;&lt;?=
                htmlspecialchars($old['message'] ?? '')
            ?&gt;&lt;/textarea&gt;
            &lt;?php if (isset($errors['message'])): ?&gt;
                &lt;span style="color:red;"&gt;&lt;?= $errors['message'] ?&gt;&lt;/span&gt;
            &lt;?php endif; ?&gt;
        &lt;/div&gt;

        &lt;button type="submit" style="padding:10px 24px; background:#3b82f6; color:white; border:none; border-radius:4px; cursor:pointer;"&gt;
            Отправить
        &lt;/button&gt;
    &lt;/form&gt;
&lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>

<h2>Что ты применил</h2>
<ul>
    <li>✅ PRG паттерн — нет повторной отправки при обновлении страницы</li>
    <li>✅ Flash-сообщения через сессию</li>
    <li>✅ Сохранение введённых данных при ошибке (<code>$old</code>)</li>
    <li>✅ Валидация с конкретными сообщениями для каждого поля</li>
    <li>✅ <code>htmlspecialchars()</code> при выводе — защита от XSS</li>
</ul>
HTML];
