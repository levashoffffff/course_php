<?php return ['title' => 'Пространства имён', 'content' => <<<'HTML'
<h1>Пространства имён (Namespaces)</h1>
<p>Namespace решает проблему конфликтов имён — два класса с одинаковым именем в разных пакетах.</p>

<h2>Объявление namespace</h2>
<pre><code class="language-php">// src/Models/User.php
namespace App\Models;

class User {
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {}
}

// src/Controllers/UserController.php
namespace App\Controllers;

use App\Models\User; // импортируем класс

class UserController {
    public function show(int $id): void {
        $user = new User($id, "Артур", "artur@mail.ru");
        // ...
    }
}</code></pre>

<h2>use — импорт классов</h2>
<pre><code class="language-php">namespace App\Services;

// Импорт одного класса
use App\Models\User;
use App\Repositories\UserRepository;

// Импорт с псевдонимом (alias)
use App\Models\User as UserModel;
use Vendor\Package\User as VendorUser; // избегаем конфликта

// Импорт нескольких из одного namespace
use App\Models\{User, Article, Comment};

// Импорт функции или константы
use function App\Helpers\formatDate;
use const App\Config\DB_HOST;

class AuthService {
    public function __construct(private UserRepository $users) {}

    public function findUser(int $id): ?User {
        return $this->users->findById($id);
    }
}</code></pre>

<h2>Структура директорий (PSR-4)</h2>
<pre><code class="language-bash">src/
├── Controllers/
│   ├── ArticleController.php   # namespace App\Controllers
│   └── UserController.php
├── Models/
│   ├── Article.php             # namespace App\Models
│   └── User.php
├── Repositories/
│   ├── ArticleRepository.php   # namespace App\Repositories
│   └── UserRepository.php
├── Services/
│   └── AuthService.php         # namespace App\Services
└── Exceptions/
    └── NotFoundException.php   # namespace App\Exceptions</code></pre>

<h2>Глобальное пространство имён</h2>
<pre><code class="language-php">namespace App\Services;

class EmailService {
    public function send(): void {
        // PDO, Exception — классы PHP, они в глобальном namespace
        // С namespace нужно писать \ или use

        try {
            $pdo = new \PDO("..."); // \ означает глобальный namespace
        } catch (\PDOException $e) {
            throw new \RuntimeException($e->getMessage());
        }

        // Или через use в начале файла:
        // use PDO;
        // use PDOException;
    }
}</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Правило именования namespace</div>
    <p>Namespace должен соответствовать структуре директорий. Если файл лежит в <code>src/Services/Email/</code> — namespace <code>App\Services\Email</code>. Это требование PSR-4 для автозагрузки.</p>
</div>
HTML];
