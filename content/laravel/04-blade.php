<?php return ['title' => 'Blade шаблоны', 'content' => <<<'HTML'
<h1>Blade — шаблонизатор Laravel</h1>
<p>Blade — простой и мощный шаблонизатор. Файлы хранятся в <code>resources/views/</code> с расширением <code>.blade.php</code>.</p>

<h2>Вывод переменных</h2>
<pre><code class="language-php">{{-- Это комментарий Blade --}}

{{-- Безопасный вывод (htmlspecialchars автоматически!) --}}
{{ $article->title }}
{{ $user->name ?? 'Гость' }}

{{-- Вывод без экранирования (ОСТОРОЖНО — XSS риск) --}}
{!! $article->content_html !!}

{{-- Условный вывод --}}
{{ $article->is_published ? 'Опубликовано' : 'Черновик' }}</code></pre>

<h2>Условия</h2>
<pre><code class="language-html">@if ($user->isAdmin())
    &lt;a href="/admin"&gt;Админка&lt;/a&gt;
@elseif ($user->isEditor())
    &lt;a href="/editor"&gt;Редактор&lt;/a&gt;
@else
    &lt;span&gt;Пользователь&lt;/span&gt;
@endif

{{-- unless = if not --}}
@unless ($user->isVerified())
    &lt;div class="alert"&gt;Подтвердите email!&lt;/div&gt;
@endunless

{{-- Проверка авторизации --}}
@auth
    &lt;a href="/logout"&gt;Выйти&lt;/a&gt;
@endauth

@guest
    &lt;a href="/login"&gt;Войти&lt;/a&gt;
@endguest</code></pre>

<h2>Циклы</h2>
<pre><code class="language-html">@foreach ($articles as $article)
    &lt;div class="article"&gt;
        &lt;h2&gt;{{ $article->title }}&lt;/h2&gt;
        &lt;p&gt;{{ $article->user->name }}&lt;/p&gt;

        {{-- $loop — специальная переменная внутри foreach --}}
        @if ($loop->first)
            &lt;span class="badge"&gt;Новинка&lt;/span&gt;
        @endif
        &lt;span&gt;{{ $loop->iteration }} из {{ $loop->count }}&lt;/span&gt;
    &lt;/div&gt;
@endforeach

@forelse ($articles as $article)
    &lt;div&gt;{{ $article->title }}&lt;/div&gt;
@empty
    &lt;p&gt;Статей пока нет&lt;/p&gt;
@endforelse

@for ($i = 1; $i <= 5; $i++)
    &lt;span&gt;{{ $i }}&lt;/span&gt;
@endfor</code></pre>

<h2>Макет (Layout) — наследование шаблонов</h2>
<pre><code class="language-html">{{-- resources/views/layouts/app.blade.php --}}
&lt;!DOCTYPE html&gt;
&lt;html lang="ru"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;@yield('title', 'MyBlog')&lt;/title&gt;
    &lt;link rel="stylesheet" href="/css/app.css"&gt;
    @stack('styles')
&lt;/head&gt;
&lt;body&gt;
    &lt;nav&gt;...навигация...&lt;/nav&gt;

    &lt;main&gt;
        @yield('content')
    &lt;/main&gt;

    &lt;footer&gt;...&lt;/footer&gt;

    @stack('scripts')
&lt;/body&gt;
&lt;/html&gt;</code></pre>

<pre><code class="language-html">{{-- resources/views/articles/show.blade.php --}}
@extends('layouts.app')

@section('title', $article->title)

@section('content')
    &lt;article&gt;
        &lt;h1&gt;{{ $article->title }}&lt;/h1&gt;
        &lt;p&gt;Автор: {{ $article->user->name }}&lt;/p&gt;
        &lt;div&gt;{!! $article->content_html !!}&lt;/div&gt;
    &lt;/article&gt;
@endsection

@push('scripts')
    &lt;script src="/js/comments.js"&gt;&lt;/script&gt;
@endpush</code></pre>

<h2>Компоненты</h2>
<pre><code class="language-bash"># Создать компонент
php artisan make:component Alert</code></pre>

<pre><code class="language-html">{{-- resources/views/components/alert.blade.php --}}
@props(['type' => 'info', 'message'])

&lt;div class="alert alert-{{ $type }}"&gt;
    {{ $message }}
&lt;/div&gt;

{{-- Использование в любом шаблоне --}}
&lt;x-alert type="success" message="Статья сохранена!" /&gt;
&lt;x-alert type="danger" :message="$errorText" /&gt;</code></pre>

<h2>Формы и CSRF</h2>
<pre><code class="language-html">&lt;form method="POST" action="{{ route('articles.store') }}"&gt;
    @csrf  {{-- Laravel автоматически генерирует CSRF токен --}}

    &lt;input type="text" name="title" value="{{ old('title') }}"&gt;

    {{-- old() возвращает значение после ошибки валидации --}}
    @error('title')
        &lt;span class="error"&gt;{{ $message }}&lt;/span&gt;
    @enderror

    &lt;button type="submit"&gt;Сохранить&lt;/button&gt;
&lt;/form&gt;

{{-- PUT/DELETE через POST + hidden поле --}}
&lt;form method="POST" action="{{ route('articles.update', $article) }}"&gt;
    @csrf
    @method('PUT')
    ...
&lt;/form&gt;</code></pre>

<h2>Flash-сообщения</h2>
<pre><code class="language-html">@if (session('success'))
    &lt;div class="alert alert-success"&gt;
        {{ session('success') }}
    &lt;/div&gt;
@endif

@if (session('error'))
    &lt;div class="alert alert-danger"&gt;
        {{ session('error') }}
    &lt;/div&gt;
@endif</code></pre>

<h2>Пагинация</h2>
<pre><code class="language-html">{{-- В контроллере: $articles = Article::paginate(10) --}}
@foreach ($articles as $article)
    ...
@endforeach

{{-- Кнопки «Предыдущая / Следующая» --}}
{{ $articles->links() }}</code></pre>
HTML];
