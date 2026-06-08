<?php return ['title' => '🔨 Практика: Защищённая авторизация', 'content' => <<<'HTML'
<h1>🔨 Практика: Полная система авторизации</h1>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Реализуй защищённую систему авторизации с:</p>
    <ol>
        <li>Регистрация с валидацией и <code>password_hash()</code></li>
        <li>Логин с <code>password_verify()</code> и <code>session_regenerate_id()</code></li>
        <li>CSRF токены на всех формах</li>
        <li>Rate limiting — блокировка после 5 неверных попыток</li>
        <li>Функция "Запомнить меня" через secure cookie</li>
        <li>Сброс пароля по email</li>
    </ol>
</div>

<h2>Rate Limiting — защита от брутфорса</h2>
<pre><code class="language-php">function checkLoginAttempts(PDO $pdo, string $ip): bool {
    // Таблица: CREATE TABLE login_attempts (ip VARCHAR(45), createdAt DATETIME)

    // Удалить старые попытки (старше 15 минут)
    $pdo->prepare("DELETE FROM login_attempts WHERE createdAt < DATE_SUB(NOW(), INTERVAL 15 MINUTE)")
        ->execute();

    // Посчитать попытки с этого IP
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ?");
    $stmt->execute([$ip]);
    $count = (int)$stmt->fetchColumn();

    return $count < 5; // разрешить если меньше 5
}

function recordFailedAttempt(PDO $pdo, string $ip): void {
    $pdo->prepare("INSERT INTO login_attempts (ip, createdAt) VALUES (?, NOW())")
        ->execute([$ip]);
}

// В обработчике логина:
$ip = $_SERVER['REMOTE_ADDR'];

if (!checkLoginAttempts($pdo, $ip)) {
    $error = "Слишком много попыток. Подождите 15 минут.";
} else {
    // ... проверяем логин/пароль
    if ($loginFailed) {
        recordFailedAttempt($pdo, $ip);
        $error = "Неверный email или пароль";
    }
}</code></pre>

<h2>"Запомнить меня"</h2>
<pre><code class="language-php">// При логине с remember me
if (isset($_POST['remember'])) {
    $token = bin2hex(random_bytes(32));

    // Сохранить токен в БД с привязкой к пользователю
    $pdo->prepare("INSERT INTO remember_tokens (userId, token, expiresAt) VALUES (?, ?, ?)")
        ->execute([$user['id'], hash('sha256', $token), date('Y-m-d', time() + 86400 * 30)]);

    // Установить cookie на 30 дней
    setcookie('remember', $token, [
        'expires'  => time() + 86400 * 30,
        'path'     => '/',
        'secure'   => true,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
}

// При каждом запросе — проверка remember cookie
if (empty($_SESSION['userId']) && isset($_COOKIE['remember'])) {
    $tokenHash = hash('sha256', $_COOKIE['remember']);
    $stmt = $pdo->prepare("
        SELECT userId FROM remember_tokens
        WHERE token = ? AND expiresAt > NOW()
    ");
    $stmt->execute([$tokenHash]);
    $row = $stmt->fetch();

    if ($row) {
        session_regenerate_id(true);
        $_SESSION['userId'] = $row['userId'];
    } else {
        // Токен недействителен — удалить cookie
        setcookie('remember', '', time() - 3600);
    }
}</code></pre>

<h2>Чеклист безопасной авторизации</h2>
<ul>
    <li>✅ <code>password_hash(PASSWORD_BCRYPT)</code> для хранения</li>
    <li>✅ <code>password_verify()</code> для проверки</li>
    <li>✅ <code>session_regenerate_id(true)</code> после логина</li>
    <li>✅ CSRF токен на форме логина</li>
    <li>✅ Rate limiting по IP</li>
    <li>✅ HTTPS + Secure cookie</li>
    <li>✅ HttpOnly cookie (JS не читает сессию)</li>
    <li>✅ SameSite=Strict cookie</li>
    <li>✅ Одинаковое сообщение при неверном логине и пароле (не давать угадать что именно неверно)</li>
</ul>
HTML];
