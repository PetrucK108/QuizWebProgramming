<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduFun - {{ isset($title) ? $title : 'Learn for Free' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1b1b18;
            --accent-color: #f53003;
            --light-bg: #FDFDFC;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: var(--light-bg);
            color: var(--primary-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: white;
            border-bottom: 1px solid #e3e3e0;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--primary-color) !important;
        }

        .nav-link {
            color: var(--primary-color) !important;
            font-size: 0.95rem;
            margin-left: 1rem;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        .nav-link.active {
            color: var(--accent-color) !important;
            font-weight: 600;
        }

        .hero-banner {
            width: 100%;
            height: 300px;
            object-fit: cover;
            margin-bottom: 2rem;
        }

        .post-card {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            align-items: stretch;
        }

        .post-card.reverse {
            flex-direction: row-reverse;
        }

        .post-image {
            flex: 0 0 30%;
            border-radius: 0.5rem;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
            text-align: center;
            padding: 1rem;
        }

        .post-image.blue {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }

        .post-image.magenta {
            background: linear-gradient(135deg, #c73e1d 0%, #6f1d77 100%);
        }

        .post-content {
            flex: 1;
        }

        .post-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .post-meta {
            font-size: 0.85rem;
            color: #706f6c;
            margin-bottom: 1rem;
        }

        .post-excerpt {
            color: #1b1b18;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .read-more-btn {
            background-color: var(--primary-color);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 2rem;
            text-decoration: none;
            display: inline-block;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .read-more-btn:hover {
            background-color: var(--accent-color);
            color: white;
            text-decoration: none;
        }

        main.container-lg {
            flex: 1 0 auto;
        }

        footer {
            background-color: white;
            color: black;
            padding: 2rem;
            text-align: center;
            font-size: 0.9rem;
            margin-top: 0;
            border-radius: 0;
        }

        @media (max-width: 768px) {

            .post-card,
            .post-card.rev erse {
                flex-direction: column;
            }

            .post-image {
                flex: 0 0 auto;
                height: 200px;
            }

            .hero-banner {
                height: 200px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-lg">
            <a class="navbar-brand" href="{{ route('home') }}">EduFun</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link {{ Route::currentRouteName() === 'home' ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Route::currentRouteName() === 'categories.index' ? 'active' : '' }}"
                            href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Category
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('posts.index', 'interactive-multimedia') }}">
                                    Interactive Multimedia
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('posts.index', 'software-engineering') }}">
                                    Software Engineering
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item"><a
                            class="nav-link {{ Route::currentRouteName() === 'writers.index' ? 'active' : '' }}"
                            href="{{ route('writers.index') }}">Writers</a></li>
                    <li class="nav-item"><a class="nav-link {{ Route::currentRouteName() === 'about' ? 'active' : '' }}"
                            href="{{ route('about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Popular</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container-lg py-4">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        &copy; EduFun 2024 | Web Programming | Kiagus Muhammad Faris Farhan | 2702289396
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
