<?php return ['title' => 'Циклы', 'content' => <<<'HTML'
<h1>Циклы</h1>
<p>Циклы позволяют выполнять код многократно. В PHP 4 вида циклов.</p>

<h2>for — когда знаешь количество итераций</h2>
<pre><code class="language-php">for ($i = 0; $i < 5; $i++) {
    echo $i . " ";
}
// 0 1 2 3 4

// Обратный отсчёт
for ($i = 10; $i >= 0; $i--) {
    echo $i . " ";
}
// 10 9 8 7 6 5 4 3 2 1 0</code></pre>

<p>Структура: <code>for (инициализация; условие; шаг)</code></p>

<h2>while — пока условие истинно</h2>
<pre><code class="language-php">$number = 1;

while ($number <= 5) {
    echo $number . " ";
    $number++;
}
// 1 2 3 4 5</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ Бесконечный цикл</div>
    <p>Если условие всегда true — цикл не остановится и сервер зависнет. Всегда убедись что переменная в условии изменяется!</p>
</div>

<h2>do-while — выполняется хотя бы один раз</h2>
<pre><code class="language-php">$num = 10;

do {
    echo $num . " ";
    $num++;
} while ($num < 5);
// Выведет: 10
// Тело выполнилось один раз, потом проверилось условие</code></pre>

<h2>foreach — для перебора массивов</h2>
<p>Самый часто используемый цикл в PHP:</p>
<pre><code class="language-php">$fruits = ["яблоко", "банан", "вишня"];

foreach ($fruits as $fruit) {
    echo $fruit . "\n";
}
// яблоко
// банан
// вишня</code></pre>

<pre><code class="language-php">// С ключами (для ассоциативных массивов)
$user = [
    'name'  => 'Артур',
    'email' => 'artur@mail.ru',
    'age'   => 25,
];

foreach ($user as $key => $value) {
    echo "$key: $value\n";
}
// name: Артур
// email: artur@mail.ru
// age: 25</code></pre>

<h3>Реальный пример — вывод статей из БД</h3>
<pre><code class="language-php">$articles = $pdo->query("SELECT * FROM article")->fetchAll();

foreach ($articles as $article) {
    echo "&lt;h2&gt;" . htmlspecialchars($article['title']) . "&lt;/h2&gt;";
    echo "&lt;p&gt;"  . htmlspecialchars($article['content']) . "&lt;/p&gt;";
}</code></pre>

<h2>break и continue</h2>
<pre><code class="language-php">// break — выход из цикла
for ($i = 0; $i < 10; $i++) {
    if ($i === 5) break;
    echo $i . " ";
}
// 0 1 2 3 4

// continue — пропустить текущую итерацию
for ($i = 0; $i < 10; $i++) {
    if ($i % 2 === 0) continue; // пропускаем чётные
    echo $i . " ";
}
// 1 3 5 7 9</code></pre>

<h2>Вложенные циклы</h2>
<pre><code class="language-php">// Таблица умножения
for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 3; $j++) {
        echo $i * $j . "\t";
    }
    echo "\n";
}
// 1  2  3
// 2  4  6
// 3  6  9</code></pre>

<h2>Цикл по массиву с изменением элементов</h2>
<pre><code class="language-php">$prices = [100, 200, 300, 400];

// Добавить скидку 10% — используем &(ссылку)
foreach ($prices as &$price) {
    $price = $price * 0.9;
}
unset($price); // ВАЖНО: обязательно после цикла со ссылкой!

print_r($prices);
// Array ( [0] => 90 [1] => 180 [2] => 270 [3] => 360 )</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Когда какой цикл использовать</div>
    <ul>
        <li><code>foreach</code> — перебор массивов и коллекций (90% случаев)</li>
        <li><code>for</code> — когда нужен счётчик или обратный порядок</li>
        <li><code>while</code> — чтение файла по строкам, опрос очереди</li>
        <li><code>do-while</code> — редко, когда нужно выполнить хотя бы раз</li>
    </ul>
</div>
HTML];
