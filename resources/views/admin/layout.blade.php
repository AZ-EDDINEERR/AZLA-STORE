<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">@vite(['resources/css/app.css','resources/js/app.js'])<title>@yield('title','Administration') | AZLA-STORE</title></head>
<body>
<aside class="admin-sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span>AZLA</span>-STORE</a>
    <nav>
        <a class="{{ request()->routeIs('admin.dashboard')?'active':'' }}" href="{{ route('admin.dashboard') }}">Tableau de bord</a>
        <a class="{{ request()->routeIs('admin.products.*')?'active':'' }}" href="{{ route('admin.products.index') }}">Produits</a>
        <a class="{{ request()->routeIs('admin.settings')?'active':'' }}" href="{{ route('admin.settings') }}">Paramètres</a>
    </nav>
</aside>
<main class="admin-main">
    @yield('content')
</main>
</body>
</html>
