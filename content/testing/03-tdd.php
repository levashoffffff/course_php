<?php return ['title' => 'TDD — разработка через тесты', 'content' => <<<'HTML'
<h1>TDD — Test-Driven Development</h1>
<p>TDD — методология, при которой тест пишется <strong>до</strong> кода. Сначала тест — потом реализация.</p>

<h2>Цикл Red → Green → Refactor</h2>

<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin:20px 0;">
    <div style="background:#7f1d1d; border:2px solid #ef4444; padding:16px; border-radius:8px; text-align:center;">
        <div style="font-size:2em;">🔴</div>
        <strong>Red</strong>
        <p style="font-size:0.85em; margin:8px 0 0;">Написать тест. Запустить — он должен упасть (код ещё не написан)</p>
    </div>
    <div style="background:#14532d; border:2px solid #22c55e; padding:16px; border-radius:8px; text-align:center;">
        <div style="font-size:2em;">🟢</div>
        <strong>Green</strong>
        <p style="font-size:0.85em; margin:8px 0 0;">Написать минимальный код чтобы тест прошёл. Пусть будет некрасиво</p>
    </div>
    <div style="background:#1e3a5f; border:2px solid #3b82f6; padding:16px; border-radius:8px; text-align:center;">
        <div style="font-size:2em;">🔵</div>
        <strong>Refactor</strong>
        <p style="font-size:0.85em; margin:8px 0 0;">Улучшить код. Тесты гарантируют что ничего не сломалось</p>
    </div>
</div>

<h2>Пример TDD: Класс корзины</h2>

<h3>Шаг 1 — Red: пишем тест</h3>
<pre><code class="language-php">// tests/Unit/CartTest.php
class CartTest extends TestCase
{
    public function test_empty_cart_has_zero_total(): void
    {
        $cart = new Cart();
        $this->assertEquals(0.0, $cart->total());
    }
}
// Запускаем: Error — класс Cart не существует ✓ (это нормально)</code></pre>

<h3>Шаг 2 — Green: минимальная реализация</h3>
<pre><code class="language-php">// src/Cart.php
class Cart
{
    public function total(): float
    {
        return 0.0; // минимум чтобы тест прошёл
    }
}
// Запускаем: OK ✓</code></pre>

<h3>Шаг 3 — Добавляем следующий тест</h3>
<pre><code class="language-php">public function test_add_item_increases_total(): void
{
    $cart = new Cart();
    $cart->add(productId: 1, price: 100.0, qty: 2);
    $this->assertEquals(200.0, $cart->total());
}

public function test_add_same_product_twice_increases_qty(): void
{
    $cart = new Cart();
    $cart->add(productId: 1, price: 50.0, qty: 1);
    $cart->add(productId: 1, price: 50.0, qty: 3);
    $this->assertCount(1, $cart->items());  // один товар
    $this->assertEquals(200.0, $cart->total());  // 50 * 4
}

public function test_remove_item(): void
{
    $cart = new Cart();
    $cart->add(productId: 1, price: 100.0, qty: 1);
    $cart->add(productId: 2, price: 50.0, qty: 1);
    $cart->remove(productId: 1);
    $this->assertCount(1, $cart->items());
    $this->assertEquals(50.0, $cart->total());
}

public function test_clear_empties_cart(): void
{
    $cart = new Cart();
    $cart->add(productId: 1, price: 100.0, qty: 1);
    $cart->clear();
    $this->assertCount(0, $cart->items());
    $this->assertEquals(0.0, $cart->total());
}</code></pre>

<h3>Шаг 4 — Green: реализуем Cart</h3>
<pre><code class="language-php">class Cart
{
    private array $items = [];

    public function add(int $productId, float $price, int $qty = 1): void
    {
        if (isset($this->items[$productId])) {
            $this->items[$productId]['qty'] += $qty;
        } else {
            $this->items[$productId] = ['price' => $price, 'qty' => $qty];
        }
    }

    public function remove(int $productId): void
    {
        unset($this->items[$productId]);
    }

    public function clear(): void
    {
        $this->items = [];
    }

    public function items(): array
    {
        return $this->items;
    }

    public function total(): float
    {
        return array_reduce(
            $this->items,
            fn($sum, $item) => $sum + $item['price'] * $item['qty'],
            0.0
        );
    }
}
// Все 5 тестов: OK ✓</code></pre>

<h2>Почему TDD работает</h2>
<ul>
    <li><strong>Ты думаешь об интерфейсе до реализации</strong> — API получается удобным для вызывающего кода</li>
    <li><strong>100% покрытие автоматически</strong> — ты пишешь ровно столько кода, сколько нужно тестам</li>
    <li><strong>Уверенность при рефакторинге</strong> — тесты поймают регрессии</li>
    <li><strong>Документация живого кода</strong> — тесты показывают как использовать класс</li>
</ul>

<h2>Когда НЕ применять TDD</h2>
<ul>
    <li>Прототипирование/исследование незнакомой области — сначала разберись, потом тестируй</li>
    <li>UI/HTML — сложно и нецелесообразно</li>
    <li>Простейший однострочный CRUD без логики</li>
</ul>

<div class="info-box tip">
    <div class="info-box-title">💡 Правило пирамиды тестирования</div>
    <p>
        <strong>Много unit-тестов</strong> (быстрые, изолированные) →
        <strong>Меньше интеграционных</strong> (с БД) →
        <strong>Мало E2E тестов</strong> (браузер, полный стек)<br><br>
        Unit тесты дёшевы. E2E тесты дороги. Инвестируй правильно.
    </p>
</div>
HTML];
