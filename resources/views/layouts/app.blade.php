<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Resumen') · CasaCuenta</title>
    <link rel="icon" href="/mark.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
<a class="skip" href="#main">Ir al contenido</a>
@auth
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <img src="/mark.svg" width="40" height="40" alt="">
            <span>CasaCuenta<small>Finanzas del hogar</small></span>
        </a>
        <div class="nav-label">ESPACIO FAMILIAR</div>
        <nav class="nav" aria-label="Navegación principal">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><x-icon name="grid"/> Resumen</a>
            <a class="{{ request()->routeIs('movements*') ? 'active' : '' }}" href="{{ route('movements') }}"><x-icon name="list"/> Movimientos</a>
            <a class="{{ request()->routeIs('household*') ? 'active' : '' }}" href="{{ route('household') }}"><x-icon name="users"/> Mi hogar</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="profile"><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}<small>Cuenta personal</small></span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout"><x-icon name="logout" :size="18"/> Cerrar sesión</button></form>
        </div>
    </aside>
    <main id="main" class="main">
        <div class="topline"><span>Mi espacio <span class="divider">/</span> @yield('title', 'Resumen')</span><span class="topbadge"><span class="dot"></span> CasaCuenta</span></div>
        @include('partials.messages')
        @yield('content')
    </main>
</div>
@else
<main id="main" class="guest-main">
    @include('partials.messages')
    @yield('content')
</main>
@endauth
</body>
</html>
