<?php return ['title' => '🔨 Практика: Калькулятор', 'content' => <<<'HTML'
<h1>🔨 Практика: Веб-калькулятор</h1>
<p>Применим всё из Модуля 1 на практике — создадим полноценный веб-калькулятор.</p>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Создай файл <code>calc.php</code> в корне проекта. Калькулятор должен:</p>
    <ol>
        <li>Показывать форму с двумя числами и выбором операции (+, -, *, /)</li>
        <li>Обрабатывать данные формы и выводить результат</li>
        <li>Обрабатывать ошибку деления на ноль</li>
        <li>Хранить историю последних 5 вычислений</li>
        <li>Кнопка "Очистить историю"</li>
    </ol>
</div>

<h2>Шаг 1 — Структура файла</h2>
<p>Создай файл <code>calc.php</code>. Весь код — в одном файле: обработка формы вверху, HTML внизу.</p>
<pre><code class="language-php">&lt;?php
session_start();

// Инициализация истории
if (!isset($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

$result = null;
$error  = null;

// Очистка истории
if (isset($_POST['clear'])) {
    $_SESSION['calc_history'] = [];
}

// Обработка вычисления
if (isset($_POST['calculate'])) {
    $a  = (float) ($_POST['a'] ?? 0);
    $b  = (float) ($_POST['b'] ?? 0);
    $op = $_POST['op'] ?? '+';

    $result = match($op) {
        '+' => $a + $b,
        '-' => $a - $b,
        '*' => $a * $b,
        '/' => $b !== 0.0 ? $a / $b : null,
        default => null,
    };

    if ($op === '/' && $b === 0.0) {
        $error = "Деление на ноль невозможно!";
    } else {
        // Добавить в историю
        $entry = "$a $op $b = $result";
        array_unshift($_SESSION['calc_history'], $entry);
        // Оставить только 5 последних
        $_SESSION['calc_history'] = array_slice($_SESSION['calc_history'], 0, 5);
    }
}
?&gt;</code></pre>

<h2>Шаг 2 — HTML форма</h2>
<pre><code class="language-php">&lt;!DOCTYPE html&gt;
&lt;html lang="ru"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;Калькулятор&lt;/title&gt;
    &lt;style&gt;
        body { font-family: sans-serif; max-width: 400px; margin: 40px auto; padding: 20px; }
        input, select { padding: 8px; margin: 5px; border-radius: 4px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .result { font-size: 1.5rem; font-weight: bold; margin: 20px 0; }
        .error  { color: red; }
        .history { background: #f5f5f5; padding: 10px; border-radius: 4px; margin-top: 20px; }
    &lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;Калькулятор&lt;/h1&gt;

    &lt;form method="POST"&gt;
        &lt;input type="number" name="a" step="any"
               value="&lt;?= htmlspecialchars($_POST['a'] ?? '') ?&gt;" placeholder="Число 1" required&gt;

        &lt;select name="op"&gt;
            &lt;?php foreach (['+','-','*','/'] as $op): ?&gt;
            &lt;option value="&lt;?= $op ?&gt;" &lt;?= ($_POST['op'] ?? '+') === $op ? 'selected' : '' ?&gt;&gt;
                &lt;?= $op ?&gt;
            &lt;/option&gt;
            &lt;?php endforeach; ?&gt;
        &lt;/select&gt;

        &lt;input type="number" name="b" step="any"
               value="&lt;?= htmlspecialchars($_POST['b'] ?? '') ?&gt;" placeholder="Число 2" required&gt;

        &lt;br&gt;&lt;br&gt;
        &lt;button type="submit" name="calculate"&gt;Вычислить&lt;/button&gt;
    &lt;/form&gt;

    &lt;?php if ($error): ?&gt;
        &lt;p class="error"&gt;&lt;?= htmlspecialchars($error) ?&gt;&lt;/p&gt;
    &lt;?php elseif ($result !== null): ?&gt;
        &lt;div class="result"&gt;= &lt;?= $result ?&gt;&lt;/div&gt;
    &lt;?php endif; ?&gt;

    &lt;?php if (!empty($_SESSION['calc_history'])): ?&gt;
    &lt;div class="history"&gt;
        &lt;h3&gt;История:&lt;/h3&gt;
        &lt;ul&gt;
            &lt;?php foreach ($_SESSION['calc_history'] as $entry): ?&gt;
            &lt;li&gt;&lt;?= htmlspecialchars($entry) ?&gt;&lt;/li&gt;
            &lt;?php endforeach; ?&gt;
        &lt;/ul&gt;
        &lt;form method="POST"&gt;
            &lt;button type="submit" name="clear" style="background:#ef4444;"&gt;Очистить историю&lt;/button&gt;
        &lt;/form&gt;
    &lt;/div&gt;
    &lt;?php endif; ?&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>

<h2>Что ты применил в этой практике</h2>
<ul>
    <li>✅ <strong>Переменные и типы</strong> — <code>(float)</code> приведение типов</li>
    <li>✅ <strong>Операторы</strong> — арифметика, <code>??</code></li>
    <li>✅ <strong>Условия</strong> — <code>match</code>, проверка деления на ноль</li>
    <li>✅ <strong>Массивы</strong> — история в <code>$_SESSION</code>, <code>array_slice</code>, <code>array_unshift</code></li>
    <li>✅ <strong>Функции</strong> — <code>htmlspecialchars</code>, <code>array_slice</code></li>
    <li>✅ <strong>Сессии</strong> — хранение истории между запросами</li>
</ul>

<div class="info-box tip">
    <div class="info-box-title">💪 Усложнённое задание</div>
    <p>Если хочешь закрепить материал глубже — добавь:</p>
    <ul>
        <li>Операцию возведения в степень (<code>**</code>)</li>
        <li>Операцию извлечения корня (<code>sqrt()</code>)</li>
        <li>Процент от числа</li>
        <li>Валидацию: запрет нечисловых значений</li>
    </ul>
</div>
HTML];
