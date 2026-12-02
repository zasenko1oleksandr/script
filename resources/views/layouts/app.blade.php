<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'База даних бібліотеки')</title>
    @vite([
'resources/css/app.css',
'resources/js/app.js'
])
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh; margin: 0; font-family: sans-serif; background-color: #f8f9fa;">

<nav style="display: flex; justify-content: center; align-items: center; gap: 20px; padding: 15px; background: #ffffff; border-bottom: 1px solid #ddd; flex-wrap: wrap;">
    <a href="{{ url('/') }}" style="color: #0d6efd; text-decoration: none; font-weight: bold;">Головна сторінка</a>
    <a href="{{ route('books.index') }}" style="color: #0d6efd; text-decoration: none; font-weight: bold;">Список літератури</a>

    @auth
        <a href="{{ route('books.create') }}" style="color: #0d6efd; text-decoration: none; font-weight: bold;">Заявка</a>
        <a href="{{ route('profile.edit') }}" style="color: #0d6efd; text-decoration: none; font-weight: bold;">Мій профіль</a>

        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
            @csrf
            <button type="submit" style="background: none; border: 1px solid #0d6efd; color: #0d6efd; padding: 4px 10px; border-radius: 4px; font-weight: bold; cursor: pointer;">
                Вийти ({{ auth()->user()->name }})
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" style="color: #0d6efd; text-decoration: none; font-weight: bold;">Увійти</a>
        <a href="{{ route('register') }}" style="color: #0d6efd; text-decoration: none; font-weight: bold;">Реєстрація</a>
    @endauth
</nav>

<main style="flex: 1; text-align: center; padding: 40px 20px;">
    @yield('content')
</main>

<footer style="text-align: center; padding: 15px; background: #e9ecef; border-top: 1px solid #ccc; font-size: 14px;">
    <p style="margin-bottom: 5px;"><strong>Тема ДКР:</strong> Реалізація бази даних бібліотеки</p>
    <p style="margin: 0;">&copy; {{ date('Y') }} КПІ ім. Ігоря Сікорського | Виконав: Засенко О. Л., гр. РІ-п51</p>
</footer>

<a href="{{ route('stats.routes') }}" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background-color: #0d6efd; color: white; padding: 10px 18px; border-radius: 30px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.2); transition: background-color 0.2s;">
    Статистика
</a>
</body>
</html>
