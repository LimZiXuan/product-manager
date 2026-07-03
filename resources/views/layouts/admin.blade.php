<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="navbar">
        <div class="navbar-inner">
            <!-- <a class="navbar-brand" href="{{ route('admin.products.index') }}">{{ config('app.name') }}</a> -->
            <div class="navbar-links">
                <a href="{{ route('admin.products.index') }}">Products</a>
            </div>
            <div class="navbar-user">
                @auth
                <span class="navbar-email">{{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Log out</button>
                </form>
                @endauth
            </div>
        </div>
    </div>

    <div class="container">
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
</body>

</html>