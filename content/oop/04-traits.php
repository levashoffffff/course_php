<?php return ['title' => 'Трейты', 'content' => <<<'HTML'
<h1>Трейты</h1>
<p>Трейт — способ переиспользовать код в нескольких классах без наследования. Решает проблему "горизонтального" переиспользования кода.</p>

<h2>Основной синтаксис</h2>
<pre><code class="language-php">trait Timestampable {
    private ?DateTime $createdAt = null;
    private ?DateTime $updatedAt = null;

    public function setCreatedAt(): void {
        $this->createdAt = new DateTime();
    }

    public function setUpdatedAt(): void {
        $this->updatedAt = new DateTime();
    }

    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }
}

trait SoftDeletable {
    private ?DateTime $deletedAt = null;

    public function softDelete(): void {
        $this->deletedAt = new DateTime();
    }

    public function isDeleted(): bool {
        return $this->deletedAt !== null;
    }

    public function restore(): void {
        $this->deletedAt = null;
    }
}

// Класс использует несколько трейтов
class Article {
    use Timestampable, SoftDeletable;

    public function __construct(public string $title) {
        $this->setCreatedAt();
    }
}

$article = new Article("PHP основы");
echo $article->getCreatedAt()->format('d.m.Y'); // сегодняшняя дата

$article->softDelete();
echo $article->isDeleted() ? "Удалена" : "Активна"; // Удалена</code></pre>

<h2>Практический трейт для PDO моделей</h2>
<pre><code class="language-php">trait HasTimestamps {
    public function touch(): void {
        static::$pdo->prepare("UPDATE " . static::TABLE . " SET updatedAt = NOW() WHERE id = ?")
            ->execute([$this->id]);
    }
}

trait Findable {
    public static function find(int $id): ?static {
        $stmt = static::$pdo->prepare("SELECT * FROM " . static::TABLE . " WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        if (!$data) return null;
        return static::fromArray($data);
    }

    public static function all(): array {
        return static::$pdo->query("SELECT * FROM " . static::TABLE)->fetchAll();
    }
}</code></pre>

<h2>Трейт для логирования</h2>
<pre><code class="language-php">trait Loggable {
    private array $logs = [];

    public function log(string $message): void {
        $this->logs[] = [
            'time'    => date('H:i:s'),
            'message' => $message,
            'class'   => static::class,
        ];
    }

    public function getLogs(): array {
        return $this->logs;
    }

    public function dumpLogs(): void {
        foreach ($this->logs as $entry) {
            echo "[{$entry['time']}] {$entry['class']}: {$entry['message']}\n";
        }
    }
}

class PaymentService {
    use Loggable;

    public function process(float $amount): bool {
        $this->log("Начало обработки платежа: $amount");
        // ... обработка
        $this->log("Платёж обработан успешно");
        return true;
    }
}

$payment = new PaymentService();
$payment->process(999.99);
$payment->dumpLogs();</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 Трейт vs Наследование vs Интерфейс</div>
    <ul>
        <li><strong>Трейт</strong> — переиспользование кода (копипаст без дублирования)</li>
        <li><strong>Наследование</strong> — "является" (Dog IS-A Animal)</li>
        <li><strong>Интерфейс</strong> — контракт "умеет" (User CAN send notifications)</li>
    </ul>
</div>
HTML];
