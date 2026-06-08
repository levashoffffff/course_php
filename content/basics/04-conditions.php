<?php return ['title' => 'Условия if / switch / match', 'content' => <<<'HTML'
<h1>Условия</h1>
<p>Условные конструкции позволяют выполнять разный код в зависимости от условия.</p>

<h2>if / elseif / else</h2>
<pre><code class="language-php">$age = 20;

if ($age >= 18) {
    echo "Совершеннолетний";
} elseif ($age >= 14) {
    echo "Подросток";
} else {
    echo "Ребёнок";
}
// Выведет: Совершеннолетний</code></pre>

<h3>Вложенные условия</h3>
<pre><code class="language-php">$isAdmin = true;
$isActive = true;

if ($isAdmin) {
    if ($isActive) {
        echo "Активный администратор";
    } else {
        echo "Заблокированный администратор";
    }
} else {
    echo "Обычный пользователь";
}</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Ранний возврат (Early Return)</div>
    <p>Вместо глубокой вложенности — выходи из функции как можно раньше. Это делает код читаемее:</p>
    <pre><code class="language-php">// Плохо — вложенность
function processUser($user) {
    if ($user) {
        if ($user['isActive']) {
            if ($user['isAdmin']) {
                // обработка...
            }
        }
    }
}

// Хорошо — ранний возврат
function processUser($user) {
    if (!$user)             return;
    if (!$user['isActive']) return;
    if (!$user['isAdmin'])  return;
    // обработка...
}</code></pre>
</div>

<h2>switch / case</h2>
<p>Удобен когда одна переменная сравнивается со многими значениями:</p>
<pre><code class="language-php">$day = "Понедельник";

switch ($day) {
    case "Понедельник":
    case "Вторник":
    case "Среда":
    case "Четверг":
    case "Пятница":
        echo "Рабочий день";
        break;
    case "Суббота":
    case "Воскресенье":
        echo "Выходной";
        break;
    default:
        echo "Неизвестный день";
}</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ Не забывай break!</div>
    <p>Без <code>break</code> выполнение "проваливается" в следующий case. Иногда это используется специально (как с рабочими днями выше), но чаще — ошибка.</p>
</div>

<h2>match (PHP 8.0+)</h2>
<p>Современная замена switch — строгое сравнение (<code>===</code>), нет провала, всегда возвращает значение:</p>
<pre><code class="language-php">$status = 2;

$text = match($status) {
    1       => "Ожидает",
    2       => "В обработке",
    3       => "Выполнен",
    4, 5    => "Отменён",  // несколько значений
    default => "Неизвестно",
};

echo $text; // В обработке</code></pre>

<pre><code class="language-php">// Практический пример — HTTP коды
$code = 404;

$message = match($code) {
    200, 201 => "Успех",
    301, 302 => "Редирект",
    401      => "Нет авторизации",
    403      => "Запрещено",
    404      => "Не найдено",
    500      => "Ошибка сервера",
    default  => "Неизвестный код",
};
echo $message; // Не найдено</code></pre>

<h2>«Истинность» в PHP</h2>
<p>PHP автоматически приводит значения к bool в условиях. Важно знать что считается <code>false</code>:</p>
<pre><code class="language-php">// Всё это false:
if (0)          { }  // ноль
if (0.0)        { }  // ноль float
if ("")         { }  // пустая строка
if ("0")        { }  // строка "0"
if ([])         { }  // пустой массив
if (null)       { }  // null

// Всё остальное — true, включая:
if (-1)         { }  // отрицательные числа
if ("false")    { }  // строка "false" (!) это true
if ([0])        { }  // массив с элементом</code></pre>

<div class="info-box danger">
    <div class="info-box-title">🔴 Ловушка: строка "0"</div>
    <p>Строка <code>"0"</code> — это <code>false</code>. Если ID пользователя равен 0, условие <code>if ($userId)</code> не сработает. Всегда используй <code>if ($userId !== null)</code> для проверки наличия значения.</p>
</div>
HTML];
