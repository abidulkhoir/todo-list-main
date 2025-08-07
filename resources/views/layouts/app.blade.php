<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Task App') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-color: #093FB4;
            --background-color: #FFFCFB;
            --accent-light: #FFD8D8;
            --accent-strong: #ED3500;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--primary-color);
        }

        .navbar {
            background-color: var(--primary-color) !important;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #fff !important;
            margin: 6px;
        }

        .navbar-brand:hover,
        .navbar-nav .nav-link:hover {
            color: var(--accent-light) !important;
        }

        .card {
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            color: var(--primary-color);
        }

        footer {
            background-color: var(--primary-color);
            color: #fff;
            padding: 1rem 0;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--accent-strong);
            border-color: var(--accent-strong);
            color: #fff;
        }

        .btn-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-light {
            color: #fff;
            border-color: #fff;
        }

        .btn-outline-light:hover {
            background-color: var(--accent-light);
            color: var(--primary-color);
            border-color: var(--accent-light);
        }

        .nav-link i,
        .btn i {
            color: var(--accent-light);
            transition: color 0.3s ease;
        }

        .nav-link:hover i,
        .btn:hover i {
            color: var(--accent-strong);
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-list-check me-1"></i> Task Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tasks.index') }}">
                            <i class="fas fa-gauge me-1"></i> Dashboard
                        </a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <span class="nav-link text-white fw-semibold">
                                <i class="fas fa-user-circle me-1"></i> Hallo {{ Auth::user()->name }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-light ms-2">
                                    <i class="fas fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        @if (!Route::is('login'))
                            <li class="nav-item btn-group">
                                <a class="btn btn-outline-light" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                            </li>
                        @endif
                        @if (!Route::is('register'))
                            <li class="nav-item btn-group">
                                <a class="btn btn-outline-light ms-2" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus"></i> Register
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="footer mt-auto">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Azkaaa`</p>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- Stack scripts --}}
    @stack('scripts')
</body>

</html>
