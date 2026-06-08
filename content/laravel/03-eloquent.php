<?php return ['title' => 'Eloquent ORM', 'content' => <<<'HTML'
<h1>Eloquent ORM</h1>
<p>Eloquent — ActiveRecord ORM Laravel. Каждая таблица БД имеет соответствующую модель. Запросы пишутся как PHP код.</p>

<h2>Модель</h2>
<pre><code class="language-php">// app/Models/Article.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Таблица: articles (автоматически из имени класса)
    // protected $table = 'articles'; // если нестандартное имя

    // Поля доступные для mass assignment
    protected $fillable = ['title', 'content', 'user_id', 'is_published'];

    // Или наоборот — запрещённые поля
    // protected $guarded = ['id'];

    // Приведение типов
    protected $casts = [
        'is_published' => 'boolean',
        'created_at'   => 'datetime',
        'views'        => 'integer',
    ];
}</code></pre>

<h2>CRUD операции</h2>
<pre><code class="language-php">// CREATE
$article = Article::create([
    'title'   => 'Мой первый пост',
    'content' => 'Контент...',
    'user_id' => 1,
]);

// Или через объект
$article = new Article();
$article->title = 'Заголовок';
$article->content = 'Текст';
$article->save();

// READ — все записи
$articles = Article::all();

// С пагинацией
$articles = Article::paginate(10);

// Найти по ID (бросает 404 если не найдено)
$article = Article::findOrFail(5);

// Первый подходящий
$article = Article::where('slug', 'my-post')->firstOrFail();

// UPDATE
$article->update(['title' => 'Новый заголовок']);

// Или
$article->title = 'Новый заголовок';
$article->save();

// DELETE
$article->delete();

// Soft delete (помечает as deleted, не удаляет)
// Добавь use SoftDeletes; и deleted_at колонку</code></pre>

<h2>Query Builder — запросы</h2>
<pre><code class="language-php">// WHERE условия
Article::where('is_published', true)->get();
Article::where('views', '>', 100)->get();
Article::whereIn('status', ['draft', 'published'])->get();
Article::whereNull('deleted_at')->get();

// ORDER, LIMIT
Article::orderBy('created_at', 'desc')->limit(5)->get();
Article::latest()->take(10)->get();  // latest() = orderBy created_at desc

// Поиск
Article::where('title', 'like', '%laravel%')->get();

// SELECT конкретных колонок
Article::select('id', 'title', 'created_at')->get();

// Цепочка условий
Article::where('is_published', true)
       ->where('user_id', auth()->id())
       ->orderBy('created_at', 'desc')
       ->paginate(10);

// COUNT, SUM
$count = Article::where('is_published', true)->count();
$totalViews = Article::sum('views');</code></pre>

<h2>Связи (Relationships)</h2>
<pre><code class="language-php">// app/Models/User.php
class User extends Model
{
    // Один User имеет много Article
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    // Многие ко многим: User подписан на многих User
    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }
}

// app/Models/Article.php
class Article extends Model
{
    // Статья принадлежит одному User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Статья имеет много Comment
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Статья имеет много Tag (через pivot)
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}</code></pre>

<h2>Использование связей</h2>
<pre><code class="language-php">// Получить автора статьи
$article = Article::find(1);
$author = $article->user;            // объект User
$name   = $article->user->name;      // строка

// Получить статьи пользователя
$user = User::find(1);
$articles = $user->articles;         // коллекция Article
$published = $user->articles()
                   ->where('is_published', true)
                   ->latest()
                   ->get();

// Eager Loading — загрузка связей одним запросом
// БЕЗ eager loading: N+1 проблема!
$articles = Article::all();
foreach ($articles as $article) {
    echo $article->user->name; // каждый раз отдельный SQL запрос!
}

// С eager loading: 2 запроса итого
$articles = Article::with('user')->get();
foreach ($articles as $article) {
    echo $article->user->name; // данные уже загружены
}

// Несколько связей сразу
$articles = Article::with(['user', 'tags', 'comments'])->paginate(10);</code></pre>

<h2>Scopes — переиспользуемые условия</h2>
<pre><code class="language-php">class Article extends Model
{
    // Scope: опубликованные
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    // Scope с параметром
    public function scopePopular(Builder $query, int $minViews = 100): Builder
    {
        return $query->where('views', '>=', $minViews);
    }
}

// Использование
Article::published()->latest()->get();
Article::published()->popular(500)->get();
Article::published()->popular()->paginate(10);</code></pre>
HTML];
