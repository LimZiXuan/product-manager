<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') - {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <h1 class="auth-brand">{{ config('app.name') }}</h1>

            @if (session('status'))
                <p class="alert alert-success">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div class="alert alert-errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
