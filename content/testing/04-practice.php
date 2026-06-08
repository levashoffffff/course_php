<?php return ['title' => '🔨 Практика: Тесты для корзины', 'content' => <<<'HTML'
<h1>🔨 Практика: Покрыть тестами Cart и OrderService</h1>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Написать полный набор тестов для двух классов:</p>
    <ol>
        <li><strong>Cart</strong> — корзина товаров (unit тесты без БД)</li>
        <li><strong>OrderService</strong> — оформление заказа (с моком репозитория)</li>
        <li>Покрытие тестами: &gt;90% строк кода</li>
        <li>Использовать DataProvider для тестов валидации</li>
        <li>Проверить как happy path, так и ошибочные сценарии</li>
    </ol>
</div>

<h2>Класс Cart для тестирования</h2>
<pre><code class="language-php">// src/Cart.php
class Cart
{
    private array $items = [];

    public function add(int $productId, float $price, int $qty = 1): void
    {
        if ($qty <= 0) throw new \InvalidArgumentException("Qty must be positive");
        if ($price < 0) throw new \InvalidArgumentException("Price cannot be negative");

        if (isset($this->items[$productId])) {
            $this->items[$productId]['qty'] += $qty;
        } else {
            $this->items[$productId] = ['price' => $price, 'qty' => $qty];
        }
    }

    public function updateQty(int $productId, int $qty): void
    {
        if (!isset($this->items[$productId])) {
            throw new \RuntimeException("Product $productId not in cart");
        }
        if ($qty <= 0) {
            $this->remove($productId);
            return;
        }
        $this->items[$productId]['qty'] = $qty;
    }

    public function remove(int $productId): void { unset($this->items[$productId]); }
    public function clear(): void { $this->items = []; }
    public function items(): array { return $this->items; }
    public function isEmpty(): bool { return empty($this->items); }
    public function count(): int { return array_sum(array_column($this->items, 'qty')); }

    public function total(): float
    {
        return array_reduce(
            $this->items,
            fn($sum, $item) => $sum + $item['price'] * $item['qty'],
            0.0
        );
    }
}</code></pre>

<h2>Решение: CartTest.php</h2>
<pre><code class="language-php">// tests/Unit/CartTest.php
use PHPUnit\Framework\TestCase;

class CartTest extends TestCase
{
    private Cart $cart;

    protected function setUp(): void
    {
        $this->cart = new Cart();
    }

    // ---- Базовое поведение ----

    public function test_new_cart_is_empty(): void
    {
        $this->assertTrue($this->cart->isEmpty());
        $this->assertCount(0, $this->cart->items());
        $this->assertEquals(0.0, $this->cart->total());
    }

    public function test_add_item(): void
    {
        $this->cart->add(productId: 1, price: 100.0, qty: 2);

        $this->assertFalse($this->cart->isEmpty());
        $this->assertCount(1, $this->cart->items());
        $this->assertEquals(200.0, $this->cart->total());
        $this->assertEquals(2, $this->cart->count());
    }

    public function test_add_same_product_accumulates_qty(): void
    {
        $this->cart->add(1, 50.0, 2);
        $this->cart->add(1, 50.0, 3);

        $this->assertCount(1, $this->cart->items());
        $this->assertEquals(5, $this->cart->count());
        $this->assertEquals(250.0, $this->cart->total());
    }

    public function test_add_multiple_products(): void
    {
        $this->cart->add(1, 100.0, 1);
        $this->cart->add(2, 200.0, 1);
        $this->cart->add(3, 50.0,  2);

        $this->assertCount(3, $this->cart->items());
        $this->assertEquals(400.0, $this->cart->total()); // 100+200+100
    }

    public function test_remove_item(): void
    {
        $this->cart->add(1, 100.0);
        $this->cart->add(2, 200.0);
        $this->cart->remove(1);

        $this->assertCount(1, $this->cart->items());
        $this->assertEquals(200.0, $this->cart->total());
    }

    public function test_remove_nonexistent_item_does_not_throw(): void
    {
        $this->cart->remove(999); // не должно бросить исключение
        $this->assertTrue($this->cart->isEmpty());
    }

    public function test_clear(): void
    {
        $this->cart->add(1, 100.0);
        $this->cart->add(2, 200.0);
        $this->cart->clear();

        $this->assertTrue($this->cart->isEmpty());
        $this->assertEquals(0.0, $this->cart->total());
    }

    public function test_update_qty(): void
    {
        $this->cart->add(1, 100.0, 3);
        $this->cart->updateQty(1, 1);

        $this->assertEquals(100.0, $this->cart->total());
    }

    public function test_update_qty_to_zero_removes_item(): void
    {
        $this->cart->add(1, 100.0, 3);
        $this->cart->updateQty(1, 0);

        $this->assertTrue($this->cart->isEmpty());
    }

    // ---- Ошибочные сценарии ----

    #[\PHPUnit\Framework\Attributes\DataProvider('invalidQtyProvider')]
    public function test_add_with_invalid_qty_throws(int $qty): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->cart->add(1, 100.0, $qty);
    }

    public static function invalidQtyProvider(): array
    {
        return [
            'zero qty'     => [0],
            'negative qty' => [-1],
            'large negative' => [-100],
        ];
    }

    public function test_add_with_negative_price_throws(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->cart->add(1, -10.0);
    }

    public function test_update_qty_for_missing_product_throws(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->cart->updateQty(999, 5);
    }
}</code></pre>

<h2>OrderService с моком</h2>
<pre><code class="language-php">// tests/Unit/OrderServiceTest.php
class OrderServiceTest extends TestCase
{
    public function test_place_order_saves_and_clears_cart(): void
    {
        $cart = new Cart();
        $cart->add(1, 100.0, 2);

        $orderRepo = $this->createMock(OrderRepositoryInterface::class);
        $orderRepo->expects($this->once())
                  ->method('save')
                  ->willReturn(42); // orderId

        $service = new OrderService($orderRepo);
        $orderId = $service->place($cart, ['name' => 'Artur', 'address' => 'Moscow']);

        $this->assertEquals(42, $orderId);
        $this->assertTrue($cart->isEmpty()); // корзина очищена
    }

    public function test_place_order_with_empty_cart_throws(): void
    {
        $cart = new Cart();
        $orderRepo = $this->createStub(OrderRepositoryInterface::class);

        $service = new OrderService($orderRepo);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage("Cart is empty");
        $service->place($cart, ['name' => 'Artur', 'address' => 'Moscow']);
    }
}</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Запуск тестов</div>
    <pre style="margin:0;background:transparent;"># Запустить все тесты
./vendor/bin/phpunit

# Запустить конкретный файл
./vendor/bin/phpunit tests/Unit/CartTest.php

# С отчётом о покрытии (требует Xdebug)
./vendor/bin/phpunit --coverage-html coverage/</pre>
</div>
HTML];
