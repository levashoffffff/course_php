<?php return ['title' => '🔨 Практика: Интернет-магазин', 'content' => <<<'HTML'
<h1>🔨 Практика: Интернет-магазин</h1>
<p>Финальная практика курса — самый сложный проект. Применяет всё изученное.</p>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Создай минимальный интернет-магазин с архитектурой MVC:</p>
    <ol>
        <li>Каталог товаров с категориями и поиском</li>
        <li>Страница товара</li>
        <li>Корзина (через сессию)</li>
        <li>Оформление заказа (форма с валидацией)</li>
        <li>Список заказов в личном кабинете</li>
        <li>Админ-панель: управление товарами и заказами</li>
    </ol>
</div>

<h2>База данных</h2>
<pre><code class="language-sql">CREATE TABLE category (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE product (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoryId  INT UNSIGNED NOT NULL,
    name        VARCHAR(255) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    stock       INT DEFAULT 0,
    img         VARCHAR(255),
    isActive    TINYINT DEFAULT 1,
    FOREIGN KEY (categoryId) REFERENCES category(id)
);

CREATE TABLE orders (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    userId    INT UNSIGNED,
    name      VARCHAR(100) NOT NULL,
    email     VARCHAR(255) NOT NULL,
    phone     VARCHAR(20),
    address   TEXT NOT NULL,
    total     DECIMAL(10,2) NOT NULL,
    status    ENUM('new','paid','shipped','delivered','cancelled') DEFAULT 'new',
    createdAt DATETIME DEFAULT NOW(),
    FOREIGN KEY (userId) REFERENCES user(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orderId   INT UNSIGNED NOT NULL,
    productId INT UNSIGNED NOT NULL,
    quantity  INT NOT NULL,
    price     DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (orderId)   REFERENCES orders(id)  ON DELETE CASCADE,
    FOREIGN KEY (productId) REFERENCES product(id)
);</code></pre>

<h2>Корзина — Cart Service</h2>
<pre><code class="language-php">class CartService {
    private const SESSION_KEY = 'cart';

    public function add(int $productId, int $qty = 1): void {
        $cart = $this->get();
        $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
        $_SESSION[self::SESSION_KEY] = $cart;
    }

    public function remove(int $productId): void {
        $cart = $this->get();
        unset($cart[$productId]);
        $_SESSION[self::SESSION_KEY] = $cart;
    }

    public function updateQty(int $productId, int $qty): void {
        if ($qty <= 0) {
            $this->remove($productId);
            return;
        }
        $cart = $this->get();
        $cart[$productId] = $qty;
        $_SESSION[self::SESSION_KEY] = $cart;
    }

    public function get(): array {
        return $_SESSION[self::SESSION_KEY] ?? [];
    }

    public function clear(): void {
        unset($_SESSION[self::SESSION_KEY]);
    }

    public function count(): int {
        return array_sum($this->get());
    }

    public function total(PDO $pdo): float {
        $cart = $this->get();
        if (empty($cart)) return 0.0;

        $ids     = implode(',', array_map('intval', array_keys($cart)));
        $products = $pdo->query("SELECT id, price FROM product WHERE id IN ($ids)")->fetchAll();

        return array_reduce($products, function ($sum, $p) use ($cart) {
            return $sum + $p['price'] * ($cart[$p['id']] ?? 0);
        }, 0.0);
    }
}</code></pre>

<h2>Оформление заказа</h2>
<pre><code class="language-php">function placeOrder(PDO $pdo, CartService $cart, array $formData): int {
    $items = $cart->get();
    if (empty($items)) throw new \LogicException("Корзина пуста");

    $pdo->beginTransaction();
    try {
        // Создать заказ
        $total = $cart->total($pdo);
        $stmt  = $pdo->prepare("INSERT INTO orders (userId,name,email,phone,address,total) VALUES (?,?,?,?,?,?)");
        $stmt->execute([
            $formData['userId'] ?? null,
            $formData['name'],
            $formData['email'],
            $formData['phone'] ?? null,
            $formData['address'],
            $total,
        ]);
        $orderId = (int)$pdo->lastInsertId();

        // Добавить позиции
        $ids      = implode(',', array_map('intval', array_keys($items)));
        $products = $pdo->query("SELECT id, price, stock FROM product WHERE id IN ($ids)")->fetchAll();

        foreach ($products as $product) {
            $qty = $items[$product['id']];
            if ($product['stock'] < $qty) {
                throw new \RuntimeException("Товара '{$product['id']}' нет в нужном количестве");
            }

            $pdo->prepare("INSERT INTO order_items (orderId,productId,quantity,price) VALUES (?,?,?,?)")
                ->execute([$orderId, $product['id'], $qty, $product['price']]);

            $pdo->prepare("UPDATE product SET stock = stock - ? WHERE id = ?")
                ->execute([$qty, $product['id']]);
        }

        $pdo->commit();
        $cart->clear();
        return $orderId;

    } catch (\Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}</code></pre>

<h2>Поздравляем! Ты прошёл курс</h2>
<div class="info-box tip">
    <div class="info-box-title">🎉 Что ты умеешь теперь</div>
    <ul>
        <li>✅ PHP синтаксис, функции, массивы</li>
        <li>✅ Работа с формами, сессиями, файлами</li>
        <li>✅ MySQL + PDO, CRUD, JOIN, транзакции</li>
        <li>✅ ООП: классы, наследование, интерфейсы, трейты</li>
        <li>✅ Безопасность: XSS, SQL-инъекции, CSRF, хэширование</li>
        <li>✅ Composer, PSR, исключения, namespace</li>
        <li>✅ MVC, паттерны проектирования, чистый код</li>
    </ul>
    <p><strong>Следующий шаг:</strong> изучи Laravel — самый популярный PHP фреймворк. Всё что ты знаешь теперь — это его основа.</p>
</div>
HTML];
