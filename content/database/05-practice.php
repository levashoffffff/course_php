<?php return ['title' => '🔨 Практика: Блог', 'content' => <<<'HTML'
<h1>🔨 Практика: Блог</h1>
<p>Это главная практика Junior-уровня. По сути ты уже смотришь на готовый результат — этот проект и есть блог!</p>

<div class="practice-task">
    <h3>Задание — собери блог с нуля</h3>
    <p>Создай новую папку <code>myblog/</code> рядом с проектом и реализуй:</p>
    <ol>
        <li>Регистрация и авторизация (хэширование пароля через <code>password_hash()</code>)</li>
        <li>Список статей с пагинацией (10 на страницу)</li>
        <li>Просмотр статьи со счётчиком просмотров</li>
        <li>CRUD для статей (только для автора)</li>
        <li>Загрузка обложки статьи</li>
        <li>Комментарии к статьям</li>
        <li>Профиль пользователя</li>
    </ol>
</div>

<h2>Структура базы данных</h2>
<pre><code class="language-sql">CREATE TABLE user (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email     VARCHAR(255) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    name      VARCHAR(100) NOT NULL,
    isAdmin   TINYINT DEFAULT 0,
    createdAt DATETIME DEFAULT NOW()
);

CREATE TABLE article (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    userId      INT UNSIGNED NOT NULL,
    title       VARCHAR(255) NOT NULL,
    content     TEXT NOT NULL,
    img         VARCHAR(255),
    views       INT DEFAULT 0,
    isPublished TINYINT DEFAULT 1,
    createdAt   DATETIME DEFAULT NOW(),
    FOREIGN KEY (userId) REFERENCES user(id)
);

CREATE TABLE comment (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    articleId    INT UNSIGNED NOT NULL,
    userId       INT UNSIGNED,
    content      TEXT NOT NULL,
    isModerative TINYINT DEFAULT 0,
    createdAt    DATETIME DEFAULT NOW(),
    FOREIGN KEY (articleId) REFERENCES article(id) ON DELETE CASCADE
);</code></pre>

<h2>Структура файлов</h2>
<pre><code class="language-bash">myblog/
├── index.php          # Точка входа, роутер
├── config/
│   ├── config.php     # DB константы
│   └── router.php     # Маршруты
├── functions/
│   └── helpers.php    # Вспомогательные функции
├── action/
│   ├── index.php      # Главная — список статей
│   ├── view.php       # Просмотр статьи
│   ├── add.php        # Создание статьи
│   ├── edit.php       # Редактирование
│   ├── delete.php     # Удаление
│   ├── login.php      # Вход
│   ├── register.php   # Регистрация
│   ├── logout.php     # Выход
│   └── profile.php    # Профиль
├── templates/
│   ├── header.php     # Шапка сайта
│   ├── footer.php     # Подвал
│   ├── index.php      # Список статей
│   ├── view.php       # Страница статьи
│   ├── add.php        # Форма добавления
│   └── ...
└── images/            # Загруженные изображения</code></pre>

<h2>Ключевые моменты для реализации</h2>

<h3>Регистрация с хэшированием пароля</h3>
<pre><code class="language-php">// Сохранить
$hash = password_hash($password, PASSWORD_BCRYPT);
$pdo->prepare("INSERT INTO user (email, password, name) VALUES (?, ?, ?)")
    ->execute([$email, $hash, $name]);

// Проверить при логине
if (password_verify($inputPassword, $user['password'])) {
    // пароль верный
}</code></pre>

<h3>Пагинация в шаблоне</h3>
<pre><code class="language-php">&lt;div class="pagination"&gt;
    &lt;?php for ($p = 1; $p <= $pages; $p++): ?&gt;
        &lt;a href="?page=&lt;?= $p ?&gt;" class="&lt;?= $p === $page ? 'active' : '' ?&gt;"&gt;
            &lt;?= $p ?&gt;
        &lt;/a&gt;
    &lt;?php endfor; ?&gt;
&lt;/div&gt;</code></pre>

<h3>Защита маршрутов</h3>
<pre><code class="language-php">// В начале action/add.php, edit.php, delete.php
$user = checkUser($pdo); // редиректит на логин если не авторизован</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Смотри на готовый код</div>
    <p>У тебя уже есть рабочий блог в этом проекте. Изучи его код — <a href="../../action/login.php" style="color:#60a5fa;">action/login.php</a>, <a href="../../action/add.php" style="color:#60a5fa;">action/add.php</a>, <a href="../../functions/helpers.php" style="color:#60a5fa;">functions/helpers.php</a>. Попробуй воспроизвести это самостоятельно!</p>
</div>
HTML];
