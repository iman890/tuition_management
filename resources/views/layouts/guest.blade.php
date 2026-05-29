<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QuickSmart')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('body_class', 'page-auth')">
    <main class="auth-page">
        <div class="auth-center-stack">
            @if(session('success'))
                <div class="alert alert-success auth-alert">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error auth-alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error auth-alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>
