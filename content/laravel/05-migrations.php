<?php return ['title' => 'Миграции и сидеры', 'content' => <<<'HTML'
<h1>Миграции и сидеры</h1>
<p>Миграции — это версионный контроль для базы данных. Команда может воспроизвести схему БД одной командой.</p>

<h2>Создание миграции</h2>
<pre><code class="language-bash"># Создать таблицу
php artisan make:migration create_articles_table

# Добавить колонку в существующую таблицу
php artisan make:migration add_views_to_articles_table

# Файл создаётся в database/migrations/2024_01_15_000000_create_articles_table.php</code></pre>

<h2>Структура миграции</h2>
<pre><code class="language-php">// database/migrations/2024_01_15_create_articles_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();                           // BIGINT UNSIGNED AUTO_INCREMENT PK
            $table->foreignId('user_id')
                  ->constrained()                   // FK → users.id
                  ->cascadeOnDelete();
            $table->string('title');                // VARCHAR(255)
            $table->string('slug')->unique();       // VARCHAR(255) UNIQUE
            $table->text('content');                // TEXT
            $table->text('excerpt')->nullable();    // TEXT NULL
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();                   // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};</code></pre>

<h2>Типы колонок</h2>
<pre><code class="language-php">$table->id();                          // bigIncrements('id')
$table->string('name', 100);           // VARCHAR(100)
$table->text('body');                  // TEXT
$table->longText('content');           // LONGTEXT
$table->integer('count');             // INT
$table->unsignedInteger('views');     // INT UNSIGNED
$table->bigInteger('amount');         // BIGINT
$table->float('price', 8, 2);        // FLOAT(8,2)
$table->decimal('total', 10, 2);     // DECIMAL(10,2)
$table->boolean('is_active');         // TINYINT(1)
$table->enum('status', ['new','active','banned']);
$table->json('settings');             // JSON
$table->date('birth_date');          // DATE
$table->datetime('published_at');    // DATETIME
$table->timestamps();                 // created_at + updated_at
$table->softDeletes();               // deleted_at (для SoftDeletes)</code></pre>

<h2>Модификаторы колонок</h2>
<pre><code class="language-php">$table->string('email')->unique();
$table->text('bio')->nullable();
$table->integer('views')->default(0);
$table->string('role')->default('user');

// Индексы
$table->index('user_id');
$table->index(['user_id', 'created_at']);  // составной индекс</code></pre>

<h2>Управление миграциями</h2>
<pre><code class="language-bash"># Применить все новые миграции
php artisan migrate

# Откатить последний batch
php artisan migrate:rollback

# Откатить N шагов
php artisan migrate:rollback --step=3

# Сбросить ВСЕ и накатить заново
php artisan migrate:fresh

# Со статусом
php artisan migrate:status</code></pre>

<h2>Seeders — тестовые данные</h2>
<pre><code class="language-bash">php artisan make:seeder ArticleSeeder</code></pre>

<pre><code class="language-php">// database/seeders/ArticleSeeder.php
class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::factory(50)->create(); // создать 50 статей через Factory
    }
}

// database/seeders/DatabaseSeeder.php
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}</code></pre>

<h2>Factories — генерация фейковых данных</h2>
<pre><code class="language-bash">php artisan make:factory ArticleFactory</code></pre>

<pre><code class="language-php">// database/factories/ArticleFactory.php
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'      => User::factory(),          // создаст User автоматически
            'title'        => fake()->sentence(6),
            'slug'         => fake()->unique()->slug(),
            'content'      => fake()->paragraphs(5, true),
            'views'        => fake()->numberBetween(0, 10000),
            'is_published' => fake()->boolean(80),      // 80% будут опубликованы
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

// Использование в тестах
$article = Article::factory()->create();
$articles = Article::factory(10)->create();

// С конкретными данными
$article = Article::factory()->create(['title' => 'Test article', 'user_id' => 1]);</code></pre>

<pre><code class="language-bash"># Наполнить БД тестовыми данными
php artisan db:seed

# Сбросить и наполнить заново
php artisan migrate:fresh --seed</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Migrations + Git = версионный контроль БД</div>
    <p>Каждый разработчик в команде делает <code>git pull</code> + <code>php artisan migrate</code> — и его локальная БД актуальна. Никакого обмена SQL-дампами вручную.</p>
</div>
HTML];
