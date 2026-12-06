<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mon Site Laravel')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        nav { background: #1e293b; padding: 15px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        main { padding: 20px; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Accueil</a>
        <a href="/accueil">Page Accueil</a>
        <a href="/a-propos">À propos</a>
        <a href="/contact">Contact</a>
    </nav>
    <main>
        @yield('content')
    </main>
</body>
</html>