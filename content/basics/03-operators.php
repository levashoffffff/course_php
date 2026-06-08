<?php return ['title' => 'Операторы', 'content' => <<<'HTML'
<h1>Операторы</h1>
<p>Операторы — это символы, выполняющие операции над значениями.</p>

<h2>Арифметические операторы</h2>
<pre><code class="language-php">$a = 10;
$b = 3;

echo $a + $b;  // 13 — сложение
echo $a - $b;  // 7  — вычитание
echo $a * $b;  // 30 — умножение
echo $a / $b;  // 3.333... — деление
echo $a % $b;  // 1  — остаток от деления (модуль)
echo $a ** $b; // 1000 — возведение в степень (PHP 5.6+)</code></pre>

<h2>Операторы присваивания</h2>
<pre><code class="language-php">$x = 10;

$x += 5;  // $x = $x + 5 = 15
$x -= 3;  // $x = $x - 3 = 12
$x *= 2;  // $x = $x * 2 = 24
$x /= 4;  // $x = $x / 4 = 6
$x %= 4;  // $x = $x % 4 = 2

// Инкремент / декремент
$count = 0;
$count++;   // $count = 1 (постфиксный — вернёт старое значение)
++$count;   // $count = 2 (префиксный — вернёт новое значение)
$count--;   // $count = 1</code></pre>

<h2>Операторы сравнения</h2>
<pre><code class="language-php">$a = 5;
$b = "5";

var_dump($a == $b);  // true  — равно (сравнивает только значение)
var_dump($a === $b); // false — идентично (значение И тип)
var_dump($a != $b);  // false — не равно
var_dump($a !== $b); // true  — не идентично

var_dump(10 > 5);    // true
var_dump(10 < 5);    // false
var_dump(10 >= 10);  // true
var_dump(10 <= 9);   // false</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ == vs === — важно!</div>
    <p>Всегда используй <code>===</code> для сравнения. Оператор <code>==</code> приводит типы и может давать неожиданные результаты: <code>0 == "abc"</code> — это <strong>true</strong> в старых версиях PHP!</p>
</div>

<h2>Оператор «космический корабль» (&lt;=&gt;)</h2>
<pre><code class="language-php">echo 1 <=> 2;  // -1 (левый меньше)
echo 2 <=> 2;  //  0 (равны)
echo 3 <=> 2;  //  1 (левый больше)

// Полезен для сортировки
usort($array, fn($a, $b) => $a['price'] <=> $b['price']);</code></pre>

<h2>Логические операторы</h2>
<pre><code class="language-php">$isAdmin = true;
$isActive = false;

var_dump($isAdmin && $isActive); // false — И (оба true)
var_dump($isAdmin || $isActive); // true  — ИЛИ (хотя бы один true)
var_dump(!$isAdmin);             // false — НЕ

// Пример из реальной жизни
if ($isAdmin && $isActive) {
    echo "Доступ разрешён";
}</code></pre>

<h2>Тернарный оператор</h2>
<p>Короткая форма if/else — возвращает одно из двух значений:</p>
<pre><code class="language-php">$age = 20;

// condition ? если_true : если_false
$status = $age >= 18 ? "совершеннолетний" : "несовершеннолетний";
echo $status; // совершеннолетний

// Используется для вывода в шаблонах
echo $isAdmin ? "Администратор" : "Пользователь";</code></pre>

<h2>Оператор объединения с null (??)</h2>
<p>Возвращает левый операнд если он не <code>null</code>, иначе правый. Очень часто используется в PHP:</p>
<pre><code class="language-php">$name = $_GET['name'] ?? 'Гость';
// Если GET параметр 'name' есть — берём его, иначе "Гость"

$userId = $_SESSION['userId'] ?? null;
// Из сессии или null если не залогинен

// Можно цеплять
$value = $a ?? $b ?? $c ?? 'default';</code></pre>

<h2>Оператор конкатенации строк</h2>
<pre><code class="language-php">$hello = "Привет" . ", " . "мир" . "!";
echo $hello; // Привет, мир!

$str  = "Привет";
$str .= ", мир!"; // Добавить к строке
echo $str; // Привет, мир!</code></pre>
HTML];
