<?php return ['title' => 'CLI скрипты и Cron', 'content' => <<<'HTML'
<h1>CLI скрипты и Cron</h1>
<p>Не весь PHP запускается через браузер. CLI скрипты выполняются в терминале: импорт данных, очистка таблиц, генерация отчётов, отправка уведомлений по расписанию.</p>

<h2>Первый CLI скрипт</h2>
<pre><code class="language-php">#!/usr/bin/env php
&lt;?php
// scripts/hello.php

// Аргументы командной строки
// php scripts/hello.php Artur 25
$script = $argv[0];  // scripts/hello.php
$name   = $argv[1] ?? 'World';
$age    = $argv[2] ?? null;

echo "Hello, $name!" . PHP_EOL;

if ($age) {
    echo "Age: $age" . PHP_EOL;
}

// Переменная $argc — количество аргументов
echo "Total args: $argc" . PHP_EOL;</code></pre>

<pre><code class="language-bash">php scripts/hello.php Artur 25
# Hello, Artur!
# Age: 25
# Total args: 3</code></pre>

<h2>Реальный CLI скрипт: очистка старых сессий</h2>
<pre><code class="language-php">#!/usr/bin/env php
&lt;?php
// scripts/cleanup-sessions.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

// CLI скрипт запускается без веб-контекста
// Нет $_GET, $_POST, нет HTTP заголовков

$pdo = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER, DB_PASSWORD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$days = (int)($argv[1] ?? 30); // по умолчанию 30 дней

$stmt = $pdo->prepare("DELETE FROM sessions WHERE last_activity < ?");
$stmt->execute([time() - ($days * 86400)]);

$deleted = $stmt->rowCount();

echo date('Y-m-d H:i:s') . " Deleted $deleted sessions older than $days days" . PHP_EOL;</code></pre>

<h2>Обработка ошибок в CLI</h2>
<pre><code class="language-php">#!/usr/bin/env php
&lt;?php
// Вывод ошибок — в stderr, не stdout
function error(string $message): void
{
    fwrite(STDERR, "[ERROR] $message" . PHP_EOL);
}

function info(string $message): void
{
    echo "[INFO]  $message" . PHP_EOL;
}

// Коды завершения: 0 = успех, > 0 = ошибка
try {
    info("Starting import...");
    // ... ваша логика ...
    info("Done: 150 records imported");
    exit(0);  // успех
} catch (Exception $e) {
    error("Import failed: " . $e->getMessage());
    exit(1);  // ошибка
}</code></pre>

<h2>Cron — расписание задач</h2>
<pre><code class="language-bash"># Открыть cron-таблицу
crontab -e

# Формат:
# минута  час  день_месяца  месяц  день_недели  команда
#   *      *       *          *         *

# Каждый день в 02:00
0 2 * * * /usr/bin/php /var/www/scripts/cleanup-sessions.php >> /var/log/cleanup.log 2>&1

# Каждые 5 минут
*/5 * * * * /usr/bin/php /var/www/scripts/send-notifications.php

# Каждое воскресенье в 00:00
0 0 * * 0 /usr/bin/php /var/www/scripts/weekly-report.php

# Первый день каждого месяца в 06:00
0 6 1 * * /usr/bin/php /var/www/scripts/monthly-stats.php</code></pre>

<h2>Примеры задач для Cron</h2>
<pre><code class="language-php">// scripts/send-digest.php — рассылка дайджеста
$articles = $pdo->query("
    SELECT title, slug FROM article
    WHERE is_published = 1
    AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY views DESC
    LIMIT 5
")->fetchAll();

if (empty($articles)) {
    echo "No new articles this week, skipping" . PHP_EOL;
    exit(0);
}

// Получить подписчиков
$subscribers = $pdo->query("SELECT email FROM users WHERE digest_enabled = 1")->fetchAll();

foreach ($subscribers as $subscriber) {
    // sendDigestEmail($subscriber['email'], $articles);
    echo "Sent to: {$subscriber['email']}" . PHP_EOL;
}

echo "Digest sent to " . count($subscribers) . " subscribers" . PHP_EOL;</code></pre>

<h2>Laravel Artisan команды</h2>
<pre><code class="language-bash">php artisan make:command SendWeeklyDigest</code></pre>

<pre><code class="language-php">// app/Console/Commands/SendWeeklyDigest.php
class SendWeeklyDigest extends Command
{
    protected $signature   = 'digest:send {--force : отправить даже если нет новых статей}';
    protected $description = 'Отправить еженедельный дайджест подписчикам';

    public function handle(): int
    {
        $articles = Article::published()
            ->where('created_at', '>=', now()->subWeek())
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        if ($articles->isEmpty() && !$this->option('force')) {
            $this->info('No new articles, skipping.');
            return Command::SUCCESS;
        }

        $subscribers = User::where('digest_enabled', true)->get();

        $bar = $this->output->createProgressBar($subscribers->count());

        foreach ($subscribers as $user) {
            Mail::to($user)->send(new WeeklyDigestMail($articles));
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Digest sent to {$subscribers->count()} users.");
        return Command::SUCCESS;
    }
}

// Запуск
// php artisan digest:send
// php artisan digest:send --force</code></pre>

<h2>Расписание в Laravel</h2>
<pre><code class="language-php">// app/Console/Kernel.php (или bootstrap/app.php в Laravel 11)
$schedule->command('digest:send')->weekly()->sundays()->at('08:00');
$schedule->command('cleanup:sessions')->daily()->at('02:00');

// Один cron job в системе — остальное управляет Laravel
// * * * * * cd /var/www && php artisan schedule:run >> /dev/null 2>&1</code></pre>
HTML];
