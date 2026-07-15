<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriGest - @yield('title', 'Gestion des Parcelles')</title>
    
    <!-- Bootstrap 5 CSS (via CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons (via CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Quelques styles personnalisés rapides -->
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .footer { margin-top: 3rem; padding: 1.5rem 0; background-color: #343a40; color: white; text-align: center; }
    </style>
</head>
<body>

    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="{{ route('parcelles.index') }}">🌱 AgriGest</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('parcelles.index') }}">Toutes les parcelles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('parcelles.create') }}"><i class="bi bi-plus-circle"></i> Ajouter une parcelle</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="container">
        <!-- C'est ici que les autres pages viendront s'insérer -->
        @yield('content')
    </main>

    <!-- Pied de page -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">© {{ date('Y') }} Coopérative Agricole - Projet AgriGest</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle (via CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
