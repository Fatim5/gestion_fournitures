<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Gestion des Fournitures')</title>

    <!-- MDBootstrap CSS (hébergé localement) -->
    <link href="{{ asset('vendor/mdb/mdb.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .navbar-brand { font-weight: 600; letter-spacing: 0.3px; }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.15); }
        .card { border: none; border-radius: 1rem; transition: transform .2s ease, box-shadow .2s ease; }
        .btn { border-radius: 0.5rem; }

        .hero-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
            border-radius: 1rem;
        }
        .hero-gradient .text-muted { color: rgba(255,255,255,0.85) !important; }

        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); }
        .stat-icon {
            width: 56px; height: 56px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; margin: 0 auto 0.75rem;
        }
        .dept-row { border-bottom: 1px solid #f0f0f0; padding: 0.5rem 0; }
        .dept-row:last-child { border-bottom: none; }
        .dept-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 8px; }

        .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: #f8f9fc; }
        .table-hover > tbody > tr:hover > * { background-color: #eef1f8; }

        .navbar-toggler { border-color: rgba(255,255,255,0.6); }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('accueil') }}">
                <i class="fas fa-boxes-stacked me-2"></i>
                Suivi des Fournitures
            </a>

            <button class="navbar-toggler border-0" type="button" data-mdb-toggle="collapse" data-mdb-target="#navMenu">
                <i class="fas fa-bars text-white fs-3"></i>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <div class="ms-auto d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('accueil') }}" class="btn btn-outline-light btn-sm">Accueil</a>
                    <a href="{{ route('afficherFournitures') }}" class="btn btn-outline-light btn-sm">Liste des demandes</a>
                    <a href="{{ route('fourniture') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Nouvelle demande
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        @if (session('succes'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-check me-2"></i>{{ session('succes') }}
                <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('erreur'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-exclamation me-2"></i>{{ session('erreur') }}
                <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('contenu')
    </div>

    <!-- MDBootstrap JS (hébergé localement, plus de dépendance CDN externe) -->
    <script src="{{ asset('vendor/mdb/mdb.umd.min.js') }}"></script>
</body>
</html>
