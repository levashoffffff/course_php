<?php return ['title' => 'Переменные и типы данных', 'content' => <<<'HTML'
<h1>Переменные и типы данных</h1>
<p>Переменная — это контейнер для хранения данных. В PHP все переменные начинаются со знака <code>$</code>.</p>

<h2>Объявление переменных</h2>
<pre><code class="language-php">&lt;?php
$name    = "Артур";
$age     = 25;
$salary  = 85000.50;
$isAdmin = true;

echo $name;   // Артур
echo $age;    // 25</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Правила именования</div>
    <p>Переменная начинается с буквы или <code>_</code>, может содержать буквы, цифры, <code>_</code>. Нельзя начинать с цифры. Используй <strong>camelCase</strong>: <code>$firstName</code>, <code>$totalPrice</code>.</p>
</div>

<h2>Типы данных</h2>
<p>PHP — динамически типизированный язык. Тип переменной определяется автоматически по значению.</p>

<h3>string — строка</h3>
<pre><code class="language-php">$name    = "Артур";          // двойные кавычки
$city    = 'Москва';         // одинарные кавычки
$message = "Привет, $name!"; // интерполяция работает только в двойных кавычках

echo $message; // Привет, Артур!</code></pre>

<h3>int — целое число</h3>
<pre><code class="language-php">$age     = 25;
$year    = 2024;
$negative = -10;
$big     = 1_000_000; // нижнее подчёркивание для читаемости (PHP 7.4+)</code></pre>

<h3>float — число с плавающей точкой</h3>
<pre><code class="language-php">$price   = 99.99;
$pi      = 3.14159;
$rate    = 0.15;</code></pre>

<h3>bool — логический тип</h3>
<pre><code class="language-php">$isActive = true;
$isAdmin  = false;
$isEmpty  = empty($name); // false если $name не пустая</code></pre>

<h3>null — отсутствие значения</h3>
<pre><code class="language-php">$result = null;
$user   = null; // пользователь ещё не загружен</code></pre>

<h2>Проверка типа</h2>
<pre><code class="language-php">$value = "42";

var_dump($value);      // string(2) "42"
echo gettype($value);  // string

// Проверки типа
is_string($value);  // true
is_int($value);     // false
is_numeric($value); // true — строка содержит число</code></pre>

<h2>Приведение типов (Type Casting)</h2>
<pre><code class="language-php">$str    = "42";
$int    = (int) $str;    // 42
$float  = (float) $str;  // 42.0
$bool   = (bool) $str;   // true

$num    = 0;
$bool2  = (bool) $num;   // false — ноль это false!

echo (int) "abc";  // 0 — нечисловая строка = 0</code></pre>

<h2>Константы</h2>
<p>Константы не меняются после объявления. Объявляются через <code>define()</code> или <code>const</code>:</p>
<pre><code class="language-php">define('DB_HOST', 'localhost');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB

const APP_NAME = 'Мой блог';

echo DB_HOST;   // localhost
echo APP_NAME;  // Мой блог</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 Константы vs переменные</div>
    <p>Константы пишутся в UPPER_CASE, не требуют <code>$</code>, доступны глобально и не могут быть изменены. Используй для настроек приложения.</p>
</div>

<h2>Строковые операции</h2>
<pre><code class="language-php">$first = "Иван";
$last  = "Иванов";

// Конкатенация
$full = $first . " " . $last; // "Иван Иванов"

// Длина строки
echo strlen($full); // 11

// Регистр
echo strtoupper($full); // ИВАН ИВАНОВ
echo strtolower($full); // иван иванов

// Поиск в строке
echo strpos($full, "Иванов"); // 5

// Замена
echo str_replace("Иванов", "Петров", $full); // Иван Петров

// Обрезка пробелов
$input = "  привет  ";
echo trim($input); // "привет"</code></pre>

<h2>Полезные функции для чисел</h2>
<pre><code class="language-php">echo abs(-5);       // 5
echo round(3.7);    // 4
echo ceil(3.1);     // 4 — округление вверх
echo floor(3.9);    // 3 — округление вниз
echo max(1, 5, 3);  // 5
echo min(1, 5, 3);  // 1
echo rand(1, 100);  // случайное число от 1 до 100</code></pre>
HTML];
