<?php return ['title' => 'Функции', 'content' => <<<'HTML'
<h1>Функции</h1>
<p>Функция — это именованный блок кода, который можно вызывать многократно. Главный принцип: <strong>DRY — Don't Repeat Yourself</strong>.</p>

<h2>Объявление и вызов</h2>
<pre><code class="language-php">function greet($name) {
    return "Привет, $name!";
}

echo greet("Артур"); // Привет, Артур!
echo greet("Иван");  // Привет, Иван!</code></pre>

<h2>Параметры и аргументы</h2>
<pre><code class="language-php">// Значения по умолчанию
function createUser($name, $role = 'user', $isActive = true) {
    return [
        'name'     => $name,
        'role'     => $role,
        'isActive' => $isActive,
    ];
}

$admin  = createUser("Артур", "admin");
$user   = createUser("Иван"); // role = 'user', isActive = true
$banned = createUser("Пётр", "user", false);</code></pre>

<h2>Возвращаемые значения</h2>
<pre><code class="language-php">function divide($a, $b) {
    if ($b === 0) {
        return null; // ранний возврат при ошибке
    }
    return $a / $b;
}

$result = divide(10, 2); // 5
$error  = divide(10, 0); // null</code></pre>

<h2>Type Hints — объявление типов (PHP 7+)</h2>
<p>Хорошая практика — указывать типы параметров и возвращаемого значения:</p>
<pre><code class="language-php">function add(int $a, int $b): int {
    return $a + $b;
}

function getFullName(string $first, string $last): string {
    return "$first $last";
}

function findUser(int $id): ?array {  // ? значит может вернуть null
    // ...
    return null; // или массив
}

function saveUser(array $data): void { // void — ничего не возвращает
    // ...
}</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Зачем type hints</div>
    <p>IDE подсказывает ошибки, код самодокументируется, PHP бросает TypeError при неправильном типе. Используй всегда в новом коде.</p>
</div>

<h2>Область видимости (scope)</h2>
<pre><code class="language-php">$globalVar = "глобальная";

function test() {
    // $globalVar недоступна внутри функции!
    echo $globalVar; // Notice: undefined variable

    // Чтобы получить доступ — используй global (нежелательно)
    global $globalVar;
    echo $globalVar; // глобальная
}

// Лучше — передавай через параметр:
function testBetter($value) {
    echo $value;
}
testBetter($globalVar); // глобальная</code></pre>

<h2>Анонимные функции (замыкания)</h2>
<pre><code class="language-php">$multiply = function($x, $y) {
    return $x * $y;
};

echo $multiply(3, 4); // 12

// Передача в другую функцию
$numbers = [3, 1, 4, 1, 5, 9];
usort($numbers, function($a, $b) {
    return $a - $b;
});
print_r($numbers); // [1, 1, 3, 4, 5, 9]</code></pre>

<h2>Стрелочные функции (PHP 7.4+)</h2>
<p>Короткий синтаксис для однострочных функций:</p>
<pre><code class="language-php">$double = fn($x) => $x * 2;
echo $double(5); // 10

// Практический пример
$prices   = [100, 200, 300];
$discounted = array_map(fn($p) => $p * 0.9, $prices);
// [90, 180, 270]

// Стрелочные функции автоматически захватывают внешние переменные
$discount = 0.2;
$final = array_map(fn($p) => $p * (1 - $discount), $prices);
// [80, 160, 240]</code></pre>

<h2>Встроенные функции — must know</h2>
<pre><code class="language-php">// Строки
strlen("hello")           // 5 — длина
strtolower("HELLO")       // "hello"
strtoupper("hello")       // "HELLO"
trim("  hello  ")         // "hello"
str_replace("a", "b", "cat") // "cbt"
strpos("hello", "ll")     // 2 — позиция подстроки
substr("hello", 1, 3)     // "ell"
explode(",", "a,b,c")     // ["a","b","c"]
implode(", ", ["a","b"])  // "a, b"
sprintf("%d items", 5)    // "5 items"

// Числа
abs(-5)     // 5
round(3.7)  // 4
rand(1,100) // случайное
number_format(1234567.891, 2, '.', ',') // "1,234,567.89"

// Массивы
count([1,2,3])            // 3
in_array(2, [1,2,3])      // true
array_key_exists('k', []) // false
array_merge([1],[2,3])    // [1,2,3]
array_unique([1,1,2,3])   // [1,2,3]</code></pre>
HTML];
