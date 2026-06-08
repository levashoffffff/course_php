<?php return ['title' => 'Хэширование паролей', 'content' => <<<'HTML'
<h1>Хэширование паролей</h1>
<p>Никогда не храни пароли в открытом виде. Даже если база данных утечёт — пароли должны быть нераскрываемы.</p>

<h2>password_hash() и password_verify()</h2>
<pre><code class="language-php">// Регистрация — хэшируем пароль перед сохранением
$password = $_POST['password'];
$hash = password_hash($password, PASSWORD_BCRYPT);
// $hash = "$2y$10$..."  — 60 символов, включает соль

$pdo->prepare("INSERT INTO user (email, password) VALUES (?, ?)")
    ->execute([$email, $hash]);

// Логин — проверяем пароль
$stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    // Пароль верный — логиним
    $_SESSION['userId'] = $user['id'];
} else {
    $error = "Неверный email или пароль";
}</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 Почему PASSWORD_BCRYPT безопасен</div>
    <p>BCrypt намеренно медленный — один хэш считается ~100мс. Это делает brute-force атаки практически невозможными. MD5 и SHA1 — молниеносные и небезопасны для паролей!</p>
</div>

<h2>Алгоритмы хэширования</h2>
<pre><code class="language-php">PASSWORD_BCRYPT  // bcrypt — надёжный, по умолчанию
PASSWORD_ARGON2I // Argon2 — более современный, требует расширение
PASSWORD_DEFAULT // текущий рекомендованный алгоритм PHP

// Стоимость (cost) — чем выше, тем медленнее и безопаснее
$options = ['cost' => 12]; // по умолчанию 10
$hash = password_hash($password, PASSWORD_BCRYPT, $options);</code></pre>

<h2>Обновление устаревшего хэша</h2>
<pre><code class="language-php">// При логине — проверь не устарел ли алгоритм
if (password_verify($inputPassword, $user['password'])) {
    // Если нужно обновить (изменился алгоритм или cost)
    if (password_needs_rehash($user['password'], PASSWORD_BCRYPT, ['cost' => 12])) {
        $newHash = password_hash($inputPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $pdo->prepare("UPDATE user SET password = ? WHERE id = ?")
            ->execute([$newHash, $user['id']]);
    }
    // логиним...
}</code></pre>

<h2>Сброс пароля</h2>
<pre><code class="language-php">// 1. Генерируем токен
$token    = bin2hex(random_bytes(32));
$expiry   = date('Y-m-d H:i:s', time() + 3600); // 1 час

$pdo->prepare("UPDATE user SET reset_token = ?, reset_expiry = ? WHERE email = ?")
    ->execute([$token, $expiry, $email]);

// 2. Отправляем ссылку на email
$link = "https://myblog.ru/reset?token=$token";
mail($email, "Сброс пароля", "Ссылка: $link");

// 3. Обработка формы с новым паролем
$token = $_GET['token'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM user WHERE reset_token = ? AND reset_expiry > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Ссылка недействительна или устарела");
}

$newHash = password_hash($_POST['password'], PASSWORD_BCRYPT);
$pdo->prepare("UPDATE user SET password = ?, reset_token = NULL, reset_expiry = NULL WHERE id = ?")
    ->execute([$newHash, $user['id']]);</code></pre>

<div class="info-box danger">
    <div class="info-box-title">🔴 Никогда не используй для паролей</div>
    <ul>
        <li><code>md5($password)</code> — небезопасно, взламывается за секунды</li>
        <li><code>sha1($password)</code> — то же самое</li>
        <li><code>base64_encode($password)</code> — это не хэш, это просто кодировка!</li>
    </ul>
</div>
HTML];
