<?php return ['title' => '🔨 Практика: Блог на Laravel', 'content' => <<<'HTML'
<h1>🔨 Практика: Блог на Laravel</h1>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Создай полноценный блог на Laravel с нуля:</p>
    <ol>
        <li>Регистрация и авторизация (Laravel Breeze)</li>
        <li>CRUD для статей (только свои)</li>
        <li>Список статей с пагинацией и поиском</li>
        <li>Комментарии к статьям</li>
        <li>Загрузка обложки статьи</li>
        <li>Панель администратора</li>
    </ol>
</div>

<h2>Шаг 1: Установка и авторизация</h2>
<pre><code class="language-bash">composer create-project laravel/laravel blog
cd blog

# Установить Breeze (регистрация/логин готовые)
composer require laravel/breeze --dev
php artisan breeze:install blade
php artisan migrate
npm install && npm run dev</code></pre>

<h2>Шаг 2: Миграции</h2>
<pre><code class="language-php">// php artisan make:migration create_articles_table
Schema::create('articles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('excerpt')->nullable();
    $table->longText('content');
    $table->string('cover')->nullable();
    $table->boolean('is_published')->default(false);
    $table->unsignedInteger('views')->default(0);
    $table->timestamps();
});

// php artisan make:migration create_comments_table
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('article_id')->constrained()->cascadeOnDelete();
    $table->text('body');
    $table->timestamps();
});</code></pre>

<h2>Шаг 3: Модели</h2>
<pre><code class="language-php">// app/Models/Article.php
class Article extends Model
{
    protected $fillable = ['user_id', 'title', 'slug', 'excerpt', 'content', 'cover', 'is_published'];
    protected $casts = ['is_published' => 'boolean'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }

    public function scopePublished($query) { return $query->where('is_published', true); }

    protected static function boot(): void {
        parent::boot();
        static::creating(function ($article) {
            $article->slug = \Str::slug($article->title) . '-' . uniqid();
        });
    }
}</code></pre>

<h2>Шаг 4: Контроллер статей</h2>
<pre><code class="language-php">// php artisan make:controller ArticleController --resource
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::published()
            ->with('user')
            ->when($request->q, fn($q, $search) => $q->where('title', 'like', "%$search%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('articles.index', compact('articles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|min:3|max:255',
            'content'      => 'required|min:10',
            'excerpt'      => 'nullable|max:500',
            'cover'        => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $article = $request->user()->articles()->create($validated);

        return redirect()->route('articles.show', $article)->with('success', 'Статья создана!');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article); // Policy: только свою статью
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Удалено');
    }
}</code></pre>

<h2>Шаг 5: Policy для прав доступа</h2>
<pre><code class="language-bash">php artisan make:policy ArticlePolicy --model=Article</code></pre>

<pre><code class="language-php">class ArticlePolicy
{
    public function update(User $user, Article $article): bool
    {
        return $user->id === $article->user_id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->id === $article->user_id || $user->isAdmin();
    }
}</code></pre>

<h2>Шаг 6: Маршруты</h2>
<pre><code class="language-php">// routes/web.php
Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// Префикс /admin для роутов
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('articles', Admin\ArticleController::class);
    Route::resource('users', Admin\UserController::class);
});</code></pre>

<div class="info-box tip">
    <div class="info-box-title">🎉 Что ты сделал на этом модуле</div>
    <ul>
        <li>✅ Установил Laravel и разобрался со структурой</li>
        <li>✅ Создал маршруты, контроллеры, модели</li>
        <li>✅ Научился работать с Eloquent ORM и связями</li>
        <li>✅ Использовал Blade шаблоны с макетами</li>
        <li>✅ Написал миграции и сидеры</li>
        <li>✅ Добавил авторизацию через Breeze и Policy</li>
    </ul>
</div>
HTML];
