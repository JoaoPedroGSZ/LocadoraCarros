<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')Lista de Carros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #fdfdfd;
            --nav-bg: #121212;
            --accent: #007bff;
            /* Azul forte */
            --text-main: #1a1a1a;
            --card-shadow: rgba(0, 0, 0, 0.08);
        }

        [data-theme="summer"] {
            --bg-body: #fffafa;
            --nav-bg: #432837;
            --accent: #ff758c;
            /* Rosa forte */
            --text-main: #2d1e26;
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            transition: 0.3s;
        }

        /* NAVBAR PREMIUM */
        .navbar-custom {
            background-color: var(--nav-bg) !important;
            margin: 20px auto;
            width: 95%;
            border-radius: 60px;
            padding: 10px 25px;
            box-shadow: 0 10px 30px var(--card-shadow);
            border: none;
        }

        .navbar-brand {
            font-weight: 800;
            color: #ffffff !important;
        }

        .navbar-brand span {
            color: var(--accent);
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 18px !important;
            border-radius: 40px;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.1);
        }

        /* BOTAO DOS FORMULARIOS (CORRIGIDO) */
        .btn-primary,
        .btn-submit,
        button[type="submit"]:not(.btn-light) {
            background-color: var(--accent) !important;
            border: none !important;
            color: #ffffff !important;
            border-radius: 50px !important;
            font-weight: 700 !important;
            padding: 12px 28px !important;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        }

        main {
            flex: 1;
            padding: 20px 0;
        }

        footer {
            background-color: var(--nav-bg);
            color: #ffffff;
            padding: 15px 0;
            text-align: center;
            font-size: 0.8rem;
            border-top: 4px solid var(--accent);
        }

        .theme-switch {
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.7rem;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('carros.index') }}">Lista de Carros</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            @if(!Route::is('login'))
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('carros.index') }}">Home</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center">
                        @auth
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm rounded-pill fw-bold px-3">Sair</button>
                            </form>
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </nav>
    <main class="container">
        @yield('content')
    </main>
</body>

</html>