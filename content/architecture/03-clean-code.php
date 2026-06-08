<?php return ['title' => 'Чистый код', 'content' => <<<'HTML'
<h1>Чистый код</h1>
<p>Чистый код — код который легко читать, понимать и изменять. Большую часть времени разработчик читает код, а не пишет.</p>

<h2>Говорящие имена</h2>
<pre><code class="language-php">// ❌ Плохо
$d = 7;
$a = getA($u);
function calc($x, $y) { return $x * $y * 0.87; }

// ✅ Хорошо
$daysUntilExpiry = 7;
$articles = getArticlesByUser($userId);
function calculatePriceWithTax(float $price, float $taxRate): float {
    return $price * (1 + $taxRate);
}</code></pre>

<h2>Функции делают одно</h2>
<pre><code class="language-php">// ❌ Функция делает слишком много
function processUser($data) {
    // валидация
    if (empty($data['email'])) throw new Exception("...");
    // хэширование
    $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
    // сохранение
    $pdo->prepare("INSERT INTO user...")->execute($data);
    // отправка письма
    mail($data['email'], "Добро пожаловать", "...");
    // логирование
    file_put_contents('log.txt', "Registered: " . $data['email']);
}

// ✅ Каждая функция делает одно
function validateRegistration(array $data): array {
    $errors = [];
    if (empty($data['email'])) $errors[] = "Email обязателен";
    if (strlen($data['password']) < 8) $errors[] = "Пароль слишком короткий";
    return $errors;
}

function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT);
}

function saveUser(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
    $stmt->execute([$data['email'], $data['password']]);
    return (int)$pdo->lastInsertId();
}</code></pre>

<h2>Избегай магических чисел</h2>
<pre><code class="language-php">// ❌ Что такое 86400? Что такое 5?
if ($attempts > 5) sleep(86400);

// ✅ Именованные константы
const MAX_LOGIN_ATTEMPTS  = 5;
const BAN_DURATION_SECONDS = 86400; // 24 часа

if ($attempts > MAX_LOGIN_ATTEMPTS) sleep(BAN_DURATION_SECONDS);</code></pre>

<h2>Условия — упрощай</h2>
<pre><code class="language-php">// ❌ Сложное условие
if ($user !== null && $user['isActive'] === 1 && $user['isAdmin'] === 1 && !$user['isBanned']) {
    // ...
}

// ✅ Вынеси в функцию с говорящим именем
function canAccessAdminPanel(array $user): bool {
    return $user['isActive'] === 1
        && $user['isAdmin'] === 1
        && !$user['isBanned'];
}

if (canAccessAdminPanel($user)) {
    // ...
}</code></pre>

<h2>DRY — Don't Repeat Yourself</h2>
<pre><code class="language-php">// ❌ Дублирование
$stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
$stmt->execute([$id]);
$article1 = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
$stmt->execute([$otherId]);
$article2 = $stmt->fetch();

// ✅ Выноси в функцию/метод
function findArticleById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

$article1 = findArticleById($pdo, $id);
$article2 = findArticleById($pdo, $otherId);</code></pre>

<h2>Комментарии — только когда необходимо</h2>
<pre><code class="language-php">// ❌ Ненужный комментарий — код и так понятен
// Получаем пользователя по ID
$user = getUserById($id);

// ❌ Закомментированный код — удаляй, не прячь
// $result = oldFunction($data);

// ✅ Комментарий объясняет ПОЧЕМУ, не ЧТО
// BCrypt намеренно медленный — защита от brute force
$hash = password_hash($password, PASSWORD_BCRYPT);

// Cloudflare передаёт реальный IP через этот заголовок
$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'];</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Правило скаута</div>
    <p>"Оставь код чище, чем он был до тебя". Видишь непонятное имя переменной — переименуй. Видишь дублирование — вынеси в функцию. Но не рефакторь то, что не трогал в этом PR.</p>
</div>
HTML];
