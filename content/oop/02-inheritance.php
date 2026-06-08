<?php return ['title' => 'Наследование', 'content' => <<<'HTML'
<h1>Наследование</h1>
<p>Наследование позволяет создавать новые классы на основе существующих, расширяя или изменяя их поведение.</p>

<h2>Базовый пример</h2>
<pre><code class="language-php">class Animal {
    public function __construct(public string $name) {}

    public function speak(): string {
        return "...";
    }

    public function describe(): string {
        return "{$this->name} говорит: {$this->speak()}";
    }
}

class Dog extends Animal {
    public function speak(): string {
        return "Гав!";
    }
}

class Cat extends Animal {
    public function speak(): string {
        return "Мяу!";
    }
}

$dog = new Dog("Шарик");
$cat = new Cat("Мурка");

echo $dog->describe(); // Шарик говорит: Гав!
echo $cat->describe(); // Мурка говорит: Мяу!</code></pre>

<h2>Ключевое слово parent::</h2>
<pre><code class="language-php">class AdminUser extends User {
    public array $permissions = [];

    public function __construct(string $name, string $email, string $password) {
        parent::__construct($name, $email, $password); // вызвать конструктор родителя
        $this->isAdmin = true;
    }

    public function getDisplayName(): string {
        return "🛡️ " . parent::getDisplayName(); // вызвать метод родителя
    }

    public function addPermission(string $permission): void {
        $this->permissions[] = $permission;
    }

    public function can(string $permission): bool {
        return in_array($permission, $this->permissions);
    }
}

$admin = new AdminUser("Артур", "artur@mail.ru", "secret");
echo $admin->getDisplayName(); // 🛡️ [Админ] Артур</code></pre>

<h2>Запрет наследования — final</h2>
<pre><code class="language-php">// Нельзя унаследовать класс
final class Singleton {
    // ...
}

class Child extends Singleton {} // Error!

// Нельзя переопределить метод
class Base {
    final public function criticalMethod(): void {
        // этот метод нельзя переопределить
    }
}</code></pre>

<h2>Реальный пример — Exception иерархия</h2>
<pre><code class="language-php">class AppException extends RuntimeException {}

class ValidationException extends AppException {
    public function __construct(private array $errors) {
        parent::__construct("Ошибка валидации");
    }

    public function getErrors(): array {
        return $this->errors;
    }
}

class NotFoundException extends AppException {
    public function __construct(string $resource, int $id) {
        parent::__construct("$resource с ID $id не найден");
    }
}

// Использование
try {
    throw new NotFoundException("Article", 42);
} catch (NotFoundException $e) {
    echo $e->getMessage(); // Article с ID 42 не найден
} catch (AppException $e) {
    echo "Ошибка приложения: " . $e->getMessage();
}</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ Не злоупотребляй наследованием</div>
    <p>Наследование создаёт жёсткую связь. Предпочитай <strong>композицию</strong> — передавай зависимости через конструктор вместо того чтобы наследовать. Принцип: "HAS-A лучше IS-A".</p>
</div>
HTML];
