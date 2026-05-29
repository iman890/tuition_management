<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QuickSmart')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="page-student-dark">
    <header class="navbar navbar-dark">
        <div class="nav-inner nav-inner-full">
            <a href="{{ route('dashboard') }}" class="logo logo-dark">
                @include('partials.logo')
                <span class="logo-text">QuickSmart</span>
            </a>
            <nav class="nav-links nav-links-dark">
                <a href="{{ route('dashboard') }}">HOME</a>
                <a href="{{ route('feedback.create') }}">FEEDBACK</a>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="nav-link-btn">LOG OUT</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="student-main">
        @if(session('success'))
            <div class="alert alert-success student-alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error student-alert">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error student-alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
