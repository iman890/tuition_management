<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QuickSmart Tuition Management System')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar navbar-dark">
        <div class="nav-inner nav-inner-full">
            <a href="{{ auth()->check() ? (auth()->user()->isStaff() ? route('home') : route('dashboard')) : route('login') }}" class="logo logo-dark">
                @include('partials.logo')
                <span class="logo-text">QuickSmart</span>
            </a>

            @auth
                @if(auth()->user()->isStaff())
                    <nav class="nav-links nav-links-dark">
                        <a href="{{ route('home') }}">HOME</a>
                        <a href="{{ route('students.create') }}">ADD NEW STUDENT</a>
                        <a href="{{ route('students.index') }}">VIEW STUDENT</a>
                        <a href="{{ route('feedback.review') }}">VIEW FEEDBACK</a>
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="nav-link-btn">LOG OUT</button>
                        </form>
                    </nav>
                @else
                    <nav class="nav-links nav-links-dark">
                        <a href="{{ route('dashboard') }}">HOME</a>
                        <a href="{{ route('feedback.create') }}">FEEDBACK</a>
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="nav-link-btn">LOG OUT</button>
                        </form>
                    </nav>
                @endif
            @endauth
        </div>
    </header>

    <main class="container main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} QuickSmart Tuition Management System</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
