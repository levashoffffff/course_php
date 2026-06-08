<?php return ['title' => 'Сессии и Cookies', 'content' => <<<'HTML'
<h1>Сессии и Cookies</h1>
<p>HTTP — протокол без состояния. Каждый запрос независим. Сессии и cookies позволяют "помнить" пользователя.</p>

<h2>Сессии</h2>
<p>Сессия хранит данные на <strong>сервере</strong>. Браузеру отправляется только ID сессии в cookie (<code>PHPSESSID</code>).</p>

<pre><code class="language-php">&lt;?php
session_start(); // ВСЕГДА первой строкой, до любого вывода

// Записать в сессию
$_SESSION['userId'] = 42;
$_SESSION['name']   = 'Артур';
$_SESSION['role']   = 'admin';

// Прочитать
echo $_SESSION['name']; // Артур

// Проверить наличие
if (isset($_SESSION['userId'])) {
    echo "Пользователь залогинен";
}

// Удалить один ключ
unset($_SESSION['role']);

// Уничтожить всю сессию (logout)
session_destroy();</code></pre>

<h3>Типичный flow авторизации</h3>
<pre><code class="language-php">// login.php — обработка входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_start();
        session_regenerate_id(true); // защита от session fixation!
        $_SESSION['userId'] = $user['id'];
        header('Location: /');
        exit;
    } else {
        $error = "Неверный email или пароль";
    }
}

// logout.php
session_start();
session_destroy();
header('Location: /login');
exit;</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ session_regenerate_id(true)</div>
    <p>После успешного логина ВСЕГДА вызывай <code>session_regenerate_id(true)</code>. Это защищает от атаки Session Fixation — злоумышленник не сможет использовать старый ID сессии.</p>
</div>

<h2>Cookies</h2>
<p>Cookie хранится в <strong>браузере</strong>. Отправляется с каждым запросом автоматически.</p>

<pre><code class="language-php">// Установить cookie (до любого вывода!)
setcookie(
    'theme',        // имя
    'dark',         // значение
    time() + 86400 * 30, // срок жизни: 30 дней
    '/',            // путь
    '',             // домен
    true,           // только HTTPS
    true            // httpOnly — недоступен из JS
);

// Прочитать
$theme = $_COOKIE['theme'] ?? 'light';

// Удалить (установить с прошедшей датой)
setcookie('theme', '', time() - 3600);</code></pre>

<h2>Сессия vs Cookie — когда что использовать</h2>

<table style="width:100%; border-collapse:collapse; margin:16px 0;">
    <tr style="background:#1e293b;">
        <th style="padding:10px; border:1px solid #334155; text-align:left;"></th>
        <th style="padding:10px; border:1px solid #334155;">Сессия</th>
        <th style="padding:10px; border:1px solid #334155;">Cookie</th>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Хранение</td>
        <td style="padding:8px; border:1px solid #334155;">Сервер</td>
        <td style="padding:8px; border:1px solid #334155;">Браузер</td>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Безопасность</td>
        <td style="padding:8px; border:1px solid #334155;">Высокая</td>
        <td style="padding:8px; border:1px solid #334155;">Ниже (можно изменить)</td>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Срок жизни</td>
        <td style="padding:8px; border:1px solid #334155;">До закрытия браузера</td>
        <td style="padding:8px; border:1px solid #334155;">Задаётся вручную</td>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Использовать для</td>
        <td style="padding:8px; border:1px solid #334155;">Авторизация, корзина</td>
        <td style="padding:8px; border:1px solid #334155;">Тема, язык, "запомнить меня"</td>
    </tr>
</table>

<h2>Flash-сообщения</h2>
<p>Сообщение которое показывается один раз (после редиректа):</p>
<pre><code class="language-php">// Установить flash
$_SESSION['flash'] = ['type' => 'success', 'text' => 'Статья сохранена!'];
header('Location: /articles');
exit;

// Показать и удалить flash (в шаблоне)
if (isset($_SESSION['flash'])):
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
?&gt;
    &lt;div class="alert alert-&lt;?= $flash['type'] ?&gt;"&gt;
        &lt;?= htmlspecialchars($flash['text']) ?&gt;
    &lt;/div&gt;
&lt;?php endif; ?&gt;</code></pre>
HTML];
