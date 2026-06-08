<?php return ['title' => 'Классы и объекты', 'content' => <<<'HTML'
<h1>Классы и объекты</h1>
<p>ООП — парадигма программирования, где код организуется вокруг объектов, а не функций и процедур.</p>

<h2>Зачем ООП?</h2>
<ul>
    <li>Код сгруппирован логически — всё о пользователе в классе User</li>
    <li>Повторное использование — один класс, много объектов</li>
    <li>Инкапсуляция — скрываем детали реализации</li>
    <li>Большие проекты становятся управляемыми</li>
</ul>

<h2>Класс и объект</h2>
<pre><code class="language-php">class User {
    // Свойства
    public string $name;
    public string $email;
    private string $password;
    public bool $isAdmin = false;

    // Конструктор — вызывается при new User()
    public function __construct(string $name, string $email, string $password) {
        $this->name     = $name;
        $this->email    = $email;
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

    // Метод
    public function getDisplayName(): string {
        return $this->isAdmin ? "[Админ] {$this->name}" : $this->name;
    }

    public function checkPassword(string $input): bool {
        return password_verify($input, $this->password);
    }
}

// Создать объект
$user = new User("Артур", "artur@mail.ru", "secret123");

echo $user->name;                // Артур
echo $user->getDisplayName();   // Артур
echo $user->checkPassword("secret123") ? "OK" : "Wrong"; // OK</code></pre>

<h2>Модификаторы доступа</h2>
<pre><code class="language-php">class BankAccount {
    public string $owner;        // Доступно везде
    protected float $balance;   // Доступно в классе и наследниках
    private string $pin;        // Только внутри класса

    public function getBalance(): float {
        return $this->balance; // читать можно через метод
    }

    public function deposit(float $amount): void {
        if ($amount <= 0) throw new InvalidArgumentException("Сумма должна быть > 0");
        $this->balance += $amount;
    }
}

$account = new BankAccount();
echo $account->owner;       // OK
echo $account->balance;     // Error: protected
echo $account->pin;         // Error: private
echo $account->getBalance(); // OK</code></pre>

<h2>Статические методы и свойства</h2>
<pre><code class="language-php">class MathHelper {
    public static function square(float $n): float {
        return $n ** 2;
    }

    public static function percent(float $value, float $total): float {
        return ($value / $total) * 100;
    }
}

// Вызов без создания объекта
echo MathHelper::square(5);         // 25
echo MathHelper::percent(30, 200);  // 15</code></pre>

<h2>Getter и Setter</h2>
<pre><code class="language-php">class Article {
    private string $title;

    public function getTitle(): string {
        return $this->title;
    }

    public function setTitle(string $title): void {
        if (strlen($title) < 3) {
            throw new InvalidArgumentException("Заголовок слишком короткий");
        }
        $this->title = trim($title);
    }
}

$article = new Article();
$article->setTitle("PHP для всех");
echo $article->getTitle();</code></pre>

<h2>Readonly свойства (PHP 8.1)</h2>
<pre><code class="language-php">class Point {
    public function __construct(
        public readonly float $x,
        public readonly float $y,
    ) {}
}

$point = new Point(3.5, 7.2);
echo $point->x; // 3.5
$point->x = 1;  // Error: нельзя изменить readonly!</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Constructor Promotion (PHP 8.0)</div>
    <p>Можно объявлять и заполнять свойства прямо в конструкторе:</p>
    <pre><code class="language-php">// Вместо:
class User {
    public string $name;
    public string $email;
    public function __construct(string $name, string $email) {
        $this->name  = $name;
        $this->email = $email;
    }
}

// Короче:
class User {
    public function __construct(
        public string $name,
        public string $email,
    ) {}
}</code></pre>
</div>
HTML];
