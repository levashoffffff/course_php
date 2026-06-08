<?php return ['title' => 'CSRF атаки', 'content' => <<<'HTML'
<h1>CSRF — Cross-Site Request Forgery</h1>
<p>CSRF заставляет авторизованного пользователя выполнить нежелательное действие на сайте.</p>

<h2>Как работает атака</h2>
<p>Пользователь залогинен на <code>bank.ru</code>. Он открывает <code>evil.com</code>, где скрыта форма:</p>
<pre><code class="language-html">&lt;!-- На evil.com --&gt;
&lt;form action="https://bank.ru/transfer" method="POST" id="hack"&gt;
    &lt;input name="to"     value="attacker_account"&gt;
    &lt;input name="amount" value="50000"&gt;
&lt;/form&gt;
&lt;script&gt;document.getElementById('hack').submit();&lt;/script&gt;</code></pre>
<p>Браузер отправит запрос с куками пользователя на bank.ru — перевод выполнится!</p>

<h2>Защита — CSRF токен</h2>
<pre><code class="language-php">// Генерация токена (при открытии формы)
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Проверка токена (при обработке формы)
function verifyCsrfToken(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die("CSRF токен недействителен");
    }
    // После проверки — обновляем токен
    unset($_SESSION['csrf_token']);
}

// В форме:
?&gt;
&lt;form method="POST"&gt;
    &lt;input type="hidden" name="_csrf" value="&lt;?= generateCsrfToken() ?&gt;"&gt;
    ...
&lt;/form&gt;

&lt;?php
// В обработчике:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken(); // проверит и выбросит ошибку если токен неверный
    // ... обработка формы
}</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ hash_equals() вместо ===</div>
    <p>Используй <code>hash_equals()</code> для сравнения токенов — он защищает от timing attacks (атак по времени).</p>
</div>

<h2>SameSite Cookie</h2>
<p>Современная дополнительная защита — браузер не отправит куки при кросс-сайтовых запросах:</p>
<pre><code class="language-php">// Установить SameSite=Strict для куков сессии
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => true,   // только HTTPS
    'httponly' => true,   // недоступен JS
    'samesite' => 'Strict' // не отправлять с других сайтов
]);
session_start();</code></pre>

<h2>Где нужен CSRF токен</h2>
<ul>
    <li>✅ Все формы с POST методом (логин, регистрация, создание, редактирование, удаление)</li>
    <li>❌ GET запросы (не должны изменять данные)</li>
    <li>❌ API с JWT/Bearer токенами (там другая защита)</li>
</ul>
HTML];
