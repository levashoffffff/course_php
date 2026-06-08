<?php return ['title' => 'Введение в PHP', 'content' => <<<'HTML'
<h1>Введение в PHP</h1>
<p>PHP (PHP: Hypertext Preprocessor) — это серверный язык программирования, созданный специально для веб-разработки. На нём написаны WordPress, Facebook (в начале), Wikipedia и миллионы других сайтов.</p>

<h2>Как работает PHP</h2>
<p>Когда ты открываешь сайт в браузере — происходит следующее:</p>
<ol>
    <li>Браузер отправляет запрос на сервер</li>
    <li>Сервер запускает PHP-скрипт</li>
    <li>PHP выполняет код, обращается к базе данных, формирует HTML</li>
    <li>Сервер отправляет готовый HTML браузеру</li>
    <li>Браузер показывает страницу пользователю</li>
</ol>
<div class="info-box info">
    <div class="info-box-title">💡 Ключевое отличие от JavaScript</div>
    <p>JavaScript выполняется в браузере (на стороне клиента). PHP выполняется на сервере — пользователь никогда не видит твой PHP-код, только результат его работы.</p>
</div>

<h2>Первый PHP-скрипт</h2>
<p>Любой PHP-код пишется внутри тегов <code>&lt;?php</code> и <code>?&gt;</code>:</p>
<pre><code class="language-php">&lt;?php
echo "Привет, мир!";
?&gt;</code></pre>

<p>Можно смешивать PHP и HTML:</p>
<pre><code class="language-php">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;h1&gt;&lt;?php echo "Привет, " . "мир!"; ?&gt;&lt;/h1&gt;
    &lt;p&gt;Сегодня: &lt;?= date('d.m.Y') ?&gt;&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Короткий тег вывода</div>
    <p><code>&lt;?= $value ?&gt;</code> — это сокращение для <code>&lt;?php echo $value; ?&gt;</code>. Используй его в шаблонах.</p>
</div>

<h2>Правила синтаксиса</h2>
<ul>
    <li>Каждая инструкция заканчивается точкой с запятой <code>;</code></li>
    <li>PHP чувствителен к регистру для переменных: <code>$name</code> и <code>$Name</code> — разные переменные</li>
    <li>Функции и ключевые слова нечувствительны к регистру: <code>echo</code> = <code>ECHO</code></li>
    <li>Комментарии: <code>// однострочный</code> и <code>/* многострочный */</code></li>
</ul>

<pre><code class="language-php">&lt;?php
// Однострочный комментарий
echo "Строка 1";

/* Многострочный
   комментарий */
echo "Строка 2";

# Тоже однострочный (реже используется)
echo "Строка 3";</code></pre>

<h2>Как запустить PHP</h2>
<p>Ты уже делал это! Команда <code>php -S localhost:8000</code> запускает встроенный веб-сервер. Открой браузер и иди на <code>http://localhost:8000</code>.</p>

<pre><code class="language-bash">cd C:/my-project
php -S localhost:8000</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ Встроенный сервер — только для разработки</div>
    <p>На продакшне используют Nginx или Apache. Встроенный сервер PHP не предназначен для реальных пользователей.</p>
</div>

<h2>Версии PHP</h2>
<p>Сейчас актуальны PHP 8.1, 8.2, 8.3. В этом курсе мы используем современный PHP 8.x — он быстрее и содержит много удобных возможностей.</p>

<pre><code class="language-bash">php -v   # Проверить версию</code></pre>
HTML];
