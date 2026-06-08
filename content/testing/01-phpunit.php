<?php return ['title' => 'PHPUnit — основы', 'content' => <<<'HTML'
<h1>PHPUnit — основы тестирования</h1>
<p>Тесты — это код, который проверяет твой код. PHPUnit — стандарт тестирования в PHP-мире. Без тестов нет Middle-разработчика.</p>

<h2>Установка</h2>
<pre><code class="language-bash">composer require --dev phpunit/phpunit ^11

# Запуск тестов
./vendor/bin/phpunit

# С verbose выводом
./vendor/bin/phpunit --testdox</code></pre>

<h2>Первый тест</h2>
<p>Каждый тест — класс наследующий <code>TestCase</code>. Каждый метод теста начинается с <code>test</code> или имеет аннотацию <code>#[Test]</code>:</p>
<pre><code class="language-php">// tests/CalculatorTest.php
use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase
{
    public function test_addition(): void
    {
        $calc = new Calculator();
        $result = $calc->add(2, 3);
        $this->assertEquals(5, $result);
    }

    public function test_division_by_zero_throws_exception(): void
    {
        $this->expectException(\DivisionByZeroError::class);

        $calc = new Calculator();
        $calc->divide(10, 0);
    }

    #[Test]
    public function it_multiplies_correctly(): void
    {
        $calc = new Calculator();
        $this->assertEquals(12, $calc->multiply(3, 4));
    }
}</code></pre>

<h2>Основные assertions</h2>
<pre><code class="language-php">// Равенство
$this->assertEquals(5, $result);          // ==
$this->assertSame('hello', $result);      // === (тип + значение)
$this->assertNotEquals(0, $result);

// Булевые
$this->assertTrue($isActive);
$this->assertFalse($isEmpty);
$this->assertNull($value);
$this->assertNotNull($user);

// Массивы и строки
$this->assertCount(3, $items);
$this->assertContains('php', $tags);
$this->assertArrayHasKey('email', $data);
$this->assertStringContains('error', $message);

// Исключения
$this->expectException(NotFoundException::class);
$this->expectExceptionMessage("User not found");

// Типы
$this->assertInstanceOf(User::class, $user);</code></pre>

<h2>setUp и tearDown</h2>
<p>Методы, которые выполняются до и после каждого теста:</p>
<pre><code class="language-php">class UserServiceTest extends TestCase
{
    private UserService $service;
    private PDO $pdo;

    protected function setUp(): void
    {
        // Создаём тестовую БД в памяти
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec("
            CREATE TABLE user (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL
            )
        ");
        $this->service = new UserService($this->pdo);
    }

    protected function tearDown(): void
    {
        // Очистка после каждого теста
        $this->pdo = null;
    }

    public function test_create_user(): void
    {
        $user = $this->service->create('artur@test.com', 'Artur');
        $this->assertEquals('Artur', $user['name']);
        $this->assertEquals('artur@test.com', $user['email']);
    }

    public function test_duplicate_email_throws(): void
    {
        $this->service->create('artur@test.com', 'Artur');

        $this->expectException(\RuntimeException::class);
        $this->service->create('artur@test.com', 'Other');
    }
}</code></pre>

<h2>Data Providers — тест с разными данными</h2>
<pre><code class="language-php">class ValidatorTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('emailProvider')]
    public function test_email_validation(string $email, bool $expected): void
    {
        $validator = new Validator();
        $this->assertEquals($expected, $validator->isValidEmail($email));
    }

    public static function emailProvider(): array
    {
        return [
            'valid email'        => ['artur@test.com', true],
            'missing @'          => ['arturtestcom',   false],
            'missing domain'     => ['artur@',         false],
            'empty string'       => ['',               false],
            'valid with subdomain' => ['me@mail.ru',   true],
        ];
    }
}</code></pre>

<h2>Конфигурация phpunit.xml</h2>
<pre><code class="language-xml">&lt;?xml version="1.0" encoding="UTF-8"?&gt;
&lt;phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"&gt;

    &lt;testsuites&gt;
        &lt;testsuite name="Unit"&gt;
            &lt;directory&gt;tests/Unit&lt;/directory&gt;
        &lt;/testsuite&gt;
        &lt;testsuite name="Integration"&gt;
            &lt;directory&gt;tests/Integration&lt;/directory&gt;
        &lt;/testsuite&gt;
    &lt;/testsuites&gt;

    &lt;coverage&gt;
        &lt;include&gt;
            &lt;directory suffix=".php"&gt;src&lt;/directory&gt;
        &lt;/include&gt;
    &lt;/coverage&gt;
&lt;/phpunit&gt;</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Структура папок</div>
    <pre style="margin:0;background:transparent;">project/
├── src/
│   ├── Calculator.php
│   └── UserService.php
├── tests/
│   ├── Unit/           ← быстрые тесты без БД
│   │   └── CalculatorTest.php
│   └── Integration/    ← тесты с реальной БД/внешними сервисами
│       └── UserServiceTest.php
└── phpunit.xml</pre>
</div>
HTML];
