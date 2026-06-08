<?php return ['title' => 'Массивы', 'content' => <<<'HTML'
<h1>Массивы</h1>
<p>Массив — это упорядоченная коллекция элементов. В PHP массивы очень мощные и гибкие.</p>

<h2>Виды массивов</h2>

<h3>Индексный массив</h3>
<pre><code class="language-php">$fruits = ["яблоко", "банан", "вишня"];
// Индексы: 0, 1, 2

echo $fruits[0]; // яблоко
echo $fruits[2]; // вишня

$fruits[] = "манго"; // добавить в конец
$fruits[1] = "груша"; // изменить элемент</code></pre>

<h3>Ассоциативный массив</h3>
<pre><code class="language-php">$user = [
    'id'    => 42,
    'name'  => 'Артур',
    'email' => 'artur@mail.ru',
    'role'  => 'admin',
];

echo $user['name'];  // Артур
echo $user['email']; // artur@mail.ru

// Добавить ключ
$user['created_at'] = date('Y-m-d');</code></pre>

<h3>Многомерный массив</h3>
<pre><code class="language-php">$articles = [
    ['id' => 1, 'title' => 'PHP для начинающих', 'views' => 1200],
    ['id' => 2, 'title' => 'ООП в PHP',           'views' => 950],
    ['id' => 3, 'title' => 'PDO и MySQL',          'views' => 1800],
];

echo $articles[0]['title']; // PHP для начинающих
echo $articles[2]['views']; // 1800</code></pre>

<h2>Полезные функции для работы с массивами</h2>

<h3>Добавление и удаление</h3>
<pre><code class="language-php">$arr = [1, 2, 3];

array_push($arr, 4, 5); // [1,2,3,4,5] — добавить в конец
array_pop($arr);         // удалить последний → [1,2,3,4]
array_unshift($arr, 0);  // [0,1,2,3,4] — добавить в начало
array_shift($arr);       // удалить первый → [1,2,3,4]</code></pre>

<h3>Поиск</h3>
<pre><code class="language-php">$roles = ['user', 'editor', 'admin'];

in_array('admin', $roles);       // true
array_search('editor', $roles);  // 1 (индекс)
array_key_exists('name', $user); // true/false</code></pre>

<h3>Сортировка</h3>
<pre><code class="language-php">$nums = [3, 1, 4, 1, 5, 9];

sort($nums);          // [1,1,3,4,5,9] — по возрастанию (сбрасывает ключи)
rsort($nums);         // [9,5,4,3,1,1] — по убыванию

$data = ['b' => 2, 'a' => 1, 'c' => 3];
asort($data);         // ['a'=>1,'b'=>2,'c'=>3] — сортировка значений, ключи сохраняются
ksort($data);         // сортировка по ключам

// Своя логика сортировки
$articles = [
    ['title' => 'B статья', 'views' => 100],
    ['title' => 'A статья', 'views' => 500],
];
usort($articles, fn($a, $b) => $b['views'] - $a['views']); // по убыванию просмотров</code></pre>

<h3>Трансформация — map, filter, reduce</h3>
<pre><code class="language-php">$prices = [100, 200, 300, 400, 500];

// array_map — применить функцию к каждому элементу
$discounted = array_map(fn($p) => $p * 0.8, $prices);
// [80, 160, 240, 320, 400]

// array_filter — оставить только подходящие элементы
$expensive = array_filter($prices, fn($p) => $p > 200);
// [300, 400, 500]

// array_reduce — свернуть в одно значение
$total = array_reduce($prices, fn($carry, $item) => $carry + $item, 0);
// 1500</code></pre>

<h3>Другие полезные функции</h3>
<pre><code class="language-php">$arr = [1, 2, 3, 4, 5];

count($arr);              // 5 — количество элементов
array_reverse($arr);      // [5,4,3,2,1]
array_unique([1,1,2,3]);  // [1,2,3]
array_slice($arr, 1, 3);  // [2,3,4] — срез
array_merge([1,2], [3,4]); // [1,2,3,4]

// Разбить массив на части
array_chunk([1,2,3,4,5], 2); // [[1,2],[3,4],[5]]

// Получить только ключи или значения
array_keys(['a'=>1,'b'=>2]);   // ['a','b']
array_values(['a'=>1,'b'=>2]); // [1,2]

// Объединить два массива в один ассоциативный
$keys   = ['name', 'age'];
$values = ['Артур', 25];
array_combine($keys, $values); // ['name'=>'Артур','age'=>25]</code></pre>

<h2>Деструктуризация массивов (PHP 7.1+)</h2>
<pre><code class="language-php">$point = [10, 20];

[$x, $y] = $point;
echo $x; // 10
echo $y; // 20

// Ассоциативный
$user = ['name' => 'Артур', 'age' => 25];
['name' => $name, 'age' => $age] = $user;
echo $name; // Артур

// В foreach
$users = [
    ['name' => 'Артур', 'role' => 'admin'],
    ['name' => 'Иван',  'role' => 'user'],
];

foreach ($users as ['name' => $name, 'role' => $role]) {
    echo "$name — $role\n";
}</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 Spread оператор (...)</div>
    <pre><code class="language-php">$a = [1, 2, 3];
$b = [4, 5, 6];
$c = [...$a, ...$b]; // [1,2,3,4,5,6]

function sum(int ...$nums): int {
    return array_sum($nums);
}
echo sum(1, 2, 3, 4); // 10</code></pre>
</div>
HTML];
