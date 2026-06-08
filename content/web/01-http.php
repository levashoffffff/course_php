<?php return ['title' => 'Как работает HTTP', 'content' => <<<'HTML'
<h1>Как работает HTTP</h1>
<p>HTTP (HyperText Transfer Protocol) — протокол передачи данных между браузером и сервером. Понимание HTTP критично для каждого PHP-разработчика.</p>

<h2>Запрос и ответ</h2>
<p>Каждое взаимодействие браузера с сервером состоит из двух частей:</p>
<pre><code class="language-http">--- Запрос (браузер → сервер) ---
GET /articles?page=2 HTTP/1.1
Host: myblog.ru
Cookie: PHPSESSID=abc123

--- Ответ (сервер → браузер) ---
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8

&lt;html&gt;...&lt;/html&gt;</code></pre>

<h2>HTTP методы</h2>
<ul>
    <li><strong>GET</strong> — получить данные (открыть страницу, поиск)</li>
    <li><strong>POST</strong> — отправить данные (форма регистрации, создание статьи)</li>
    <li><strong>PUT/PATCH</strong> — обновить данные (REST API)</li>
    <li><strong>DELETE</strong> — удалить данные (REST API)</li>
</ul>

<div class="info-box info">
    <div class="info-box-title">💡 GET vs POST</div>
    <p><strong>GET:</strong> данные в URL (<code>?name=artur&age=25</code>), ограничение ~2KB, кешируется, можно закладить в браузер.<br>
    <strong>POST:</strong> данные в теле запроса, нет ограничений по размеру, не кешируется, не виден в URL.</p>
</div>

<h2>HTTP коды ответа</h2>
<pre><code class="language-php">200 — OK, всё хорошо
201 — Created, ресурс создан
301 — Moved Permanently, постоянный редирект
302 — Found, временный редирект
400 — Bad Request, неверный запрос
401 — Unauthorized, нужна авторизация
403 — Forbidden, нет доступа
404 — Not Found, страница не найдена
422 — Unprocessable Entity, ошибка валидации
500 — Internal Server Error, ошибка сервера</code></pre>

<h2>Заголовки в PHP</h2>
<pre><code class="language-php">&lt;?php
// Установить заголовок (ПЕРЕД любым выводом!)
header('Content-Type: application/json');
header('Location: /login');          // Редирект
header('HTTP/1.1 404 Not Found');    // Код ответа

// Редирект с остановкой скрипта
header('Location: /?act=login');
exit; // ВАЖНО: иначе скрипт продолжит выполнение</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ headers already sent</div>
    <p>Функция <code>header()</code> должна вызываться ДО любого вывода HTML или echo. Если получаешь ошибку "headers already sent" — значит что-то было выведено раньше (пробел, BOM, echo).</p>
</div>

<h2>Суперглобальные переменные</h2>
<p>PHP автоматически заполняет эти массивы данными запроса:</p>
<pre><code class="language-php">$_GET     // данные из URL: ?id=5&page=2
$_POST    // данные из тела POST запроса
$_REQUEST // объединение GET + POST + COOKIE
$_SERVER  // данные сервера и запроса
$_FILES   // загруженные файлы
$_SESSION // данные сессии
$_COOKIE  // cookies браузера
$_ENV     // переменные окружения</code></pre>

<pre><code class="language-php">// Полезные данные из $_SERVER
$_SERVER['REQUEST_METHOD']  // 'GET' или 'POST'
$_SERVER['REQUEST_URI']     // '/articles?page=2'
$_SERVER['HTTP_HOST']       // 'myblog.ru'
$_SERVER['REMOTE_ADDR']     // IP клиента
$_SERVER['HTTP_USER_AGENT'] // браузер клиента
$_SERVER['DOCUMENT_ROOT']   // /var/www/html

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // обработка формы
}</code></pre>

<h2>URL и параметры</h2>
<pre><code class="language-php">// URL: /search?q=php&page=2&sort=date

$query  = $_GET['q']    ?? '';      // 'php'
$page   = (int)($_GET['page'] ?? 1); // 2
$sort   = $_GET['sort'] ?? 'date';  // 'date'

// ВАЖНО: всегда фильтруй входные данные!
$page = max(1, (int)$_GET['page']); // минимум 1, всегда int</code></pre>
HTML];
