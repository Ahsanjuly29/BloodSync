<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodSync - @yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- PWA Meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="">
    <link rel="apple-touch-icon" href="/assets/images/icons/icon-192x192.png">

    <meta name="theme-color" content="#FF0000">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pwa-handler.js'])

    <style>
        :root {
            --primary-red: #e63946;
            --primary-dark: #b71c1c;
            --gradient-red: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .text-red {
            color: var(--primary-red);
        }

        .bg-red-gradient {
            background: var(--gradient-red);
            color: white;
        }

        .btn-rounded-red {
            background-color: var(--primary-red);
            color: white;
            border-radius: 50px;
            padding: 8px 24px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }

        .btn-rounded-red:hover {
            background-color: var(--primary-dark);
            color: white;
        }

        .hero-section {
            background: var(--gradient-red);
            color: white;
            padding: 100px 0 120px 0;
            text-align: center;
        }

        .floating-search-card {
            margin-top: -60px;
            position: relative;
            z-index: 10;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .donor-card {
            border-radius: 10px;
            border: 1px solid #eaeaea;
            transition: transform 0.2s;
        }

        .donor-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .blood-badge {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-red);
            background: #ffeeee;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
    </style>
</head>

<body>

    @include('partials.nav')

    <div class="content-wrapper min-vh-100">
        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if ($errors->any())
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">&copy; {{ date('Y') }} BloodSync. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('scripts')
</body>

</html>
