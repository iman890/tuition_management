<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QuickSmart')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="page-staff-dark">
    <header class="navbar navbar-dark">
        <div class="nav-inner nav-inner-full">
            <a href="{{ route('home') }}" class="logo logo-dark">
                @include('partials.logo')
                <span class="logo-text">QuickSmart</span>
            </a>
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
        </div>
    </header>

    <main class="staff-main">
        @if(session('success'))
            <div class="alert alert-success container-alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error container-alert">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error container-alert">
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
