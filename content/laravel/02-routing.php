<?php return ['title' => 'Роутинг и контроллеры', 'content' => <<<'HTML'
<h1>Роутинг и контроллеры</h1>
<p>В Laravel маршруты описываются в <code>routes/web.php</code>. Контроллеры обрабатывают запросы и возвращают ответы.</p>

<h2>Основные маршруты</h2>
<pre><code class="language-php">// routes/web.php
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// Простой маршрут с callback
Route::get('/', function () {
    return view('welcome');
});

// Маршрут → контроллер
Route::get('/articles',         [ArticleController::class, 'index']);
Route::get('/articles/{id}',    [ArticleController::class, 'show']);
Route::get('/articles/create',  [ArticleController::class, 'create']);
Route::post('/articles',        [ArticleController::class, 'store']);
Route::get('/articles/{id}/edit', [ArticleController::class, 'edit']);
Route::put('/articles/{id}',    [ArticleController::class, 'update']);
Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);

// Resource маршруты (все 7 сразу)
Route::resource('articles', ArticleController::class);

// Именованные маршруты
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// В Blade: {{ route('articles.index') }} → /articles</code></pre>

<h2>Группы и middleware</h2>
<pre><code class="language-php">// Только для авторизованных
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);
});

// Только для гостей (неавторизованных)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Префикс URL и имён
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('articles', Admin\ArticleController::class);
    Route::resource('users', Admin\UserController::class);
});</code></pre>

<h2>Контроллер</h2>
<pre><code class="language-php">// app/Http/Controllers/ArticleController.php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // GET /articles
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('articles.index', compact('articles'));
    }

    // GET /articles/{id}
    public function show(Article $article)  // Route Model Binding!
    {
        return view('articles.show', compact('article'));
    }

    // GET /articles/create
    public function create()
    {
        return view('articles.create');
    }

    // POST /articles
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|min:3|max:255',
            'content' => 'required|min:10',
        ]);

        $article = Article::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('articles.show', $article)
                         ->with('success', 'Статья создана!');
    }

    // PUT /articles/{id}
    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article); // проверка прав

        $validated = $request->validate([
            'title'   => 'required|min:3|max:255',
            'content' => 'required|min:10',
        ]);

        $article->update($validated);

        return redirect()->route('articles.show', $article)
                         ->with('success', 'Статья обновлена!');
    }

    // DELETE /articles/{id}
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $article->delete();
        return redirect()->route('articles.index')
                         ->with('success', 'Статья удалена');
    }
}</code></pre>

<h2>Route Model Binding</h2>
<p>Laravel автоматически подгружает модель из БД по ID из URL:</p>
<pre><code class="language-php">// Обычный способ (без Laravel):
public function show(int $id) {
    $article = Article::findOrFail($id); // вручную
    ...
}

// Route Model Binding (Laravel):
public function show(Article $article) {
    // Laravel сам сделал: Article::findOrFail($id)
    // Если не найдено → автоматически 404
    return view('articles.show', compact('article'));
}</code></pre>

<h2>Валидация Request</h2>
<pre><code class="language-php">// Встроенные правила
$request->validate([
    'name'     => 'required|string|min:2|max:100',
    'email'    => 'required|email|unique:users',
    'password' => 'required|min:8|confirmed',  // проверяет password_confirmation
    'age'      => 'nullable|integer|min:18',
    'photo'    => 'nullable|image|max:2048',   // 2MB
    'role'     => 'required|in:user,admin,editor',
]);

// Form Request (выносим валидацию в отдельный класс)
// php artisan make:request StoreArticleRequest
class StoreArticleRequest extends FormRequest
{
    public function rules(): array {
        return [
            'title'   => 'required|min:3|max:255',
            'content' => 'required|min:10',
        ];
    }
}

public function store(StoreArticleRequest $request) {
    // $request уже провалидирован
    $validated = $request->validated();
}</code></pre>
HTML];
