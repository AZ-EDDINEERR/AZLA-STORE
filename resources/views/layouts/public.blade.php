<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $settings->store_name ?? 'AZLA-STORE') | AZLA-STORE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php $storeName = $settings->store_name ?? 'AZLA-STORE'; $whatsapp = $settings->whatsapp ?? ''; @endphp
<body>
<header class="public-header">
    <a class="brand" href="{{ url('/') }}"><span>AZLA</span>-STORE</a>
    <nav class="public-nav">
        <a class="{{ request()->is('/')?'active':'' }}" href="{{ url('/') }}">Accueil</a>
        <a class="{{ request()->routeIs('nouveautes')?'active':'' }}" href="{{ route('nouveautes') }}">Nouveautés</a>
        <a class="{{ request()->routeIs('vetements')?'active':'' }}" href="{{ route('vetements') }}">Vêtements</a>
        <a class="{{ request()->routeIs('accessoires')?'active':'' }}" href="{{ route('accessoires') }}">Accessoires</a>
        <a class="{{ request()->routeIs('promotions')?'active':'' }}" href="{{ route('promotions') }}">Promotions</a>
        <a class="{{ request()->routeIs('contact')?'active':'' }}" href="{{ route('contact') }}">Contact</a>
        <div class="mobile-social">
            @if($settings->instagram)<a href="{{ $settings->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>@endif
            @if($settings->facebook)<a href="{{ $settings->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-3 0-5 2-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9c0-.7.3-1 1-1z" fill="currentColor"/></svg></a>@endif
            @if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3A13 13 0 0 0 5 22l-2 7 7-2A13 13 0 1 0 16 3z" fill="#25D366"/><path d="M22.8 18.8c-.4-.2-2.2-1.1-2.5-1.2-.4-.1-.7-.2-1 .2l-1.1 1.3c-.2.3-.5.3-.8.1-2.1-1-3.5-2.5-4.2-4.1-.2-.4 0-.7.2-.9l.7-.8c.2-.2.3-.5.4-.7.1-.2 0-.5-.1-.7l-1.2-2.8c-.3-.7-.6-.6-.9-.6h-.8c-.3 0-.7.1-1 .5-.3.4-1.3 1.3-1.3 3.1s1.3 3.6 1.5 3.9c.2.3 2.6 4.1 6.4 5.5 3.7 1.4 3.7.9 4.4.9.7-.1 2.2-.9 2.5-1.8.3-.9.3-1.7.2-1.9-.1-.1-.3-.2-.7-.4z" fill="#fff"/></svg></a>@endif
        </div>
    </nav>
    <div class="header-social">
        @if($settings->instagram)
            <a href="{{ $settings->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
        @endif
        @if($settings->facebook)
            <a href="{{ $settings->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-3 0-5 2-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9c0-.7.3-1 1-1z" fill="currentColor"/></svg></a>
        @endif
        @if($whatsapp)
            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3A13 13 0 0 0 5 22l-2 7 7-2A13 13 0 1 0 16 3z" fill="#25D366"/><path d="M22.8 18.8c-.4-.2-2.2-1.1-2.5-1.2-.4-.1-.7-.2-1 .2l-1.1 1.3c-.2.3-.5.3-.8.1-2.1-1-3.5-2.5-4.2-4.1-.2-.4 0-.7.2-.9l.7-.8c.2-.2.3-.5.4-.7.1-.2 0-.5-.1-.7l-1.2-2.8c-.3-.7-.6-.6-.9-.6h-.8c-.3 0-.7.1-1 .5-.3.4-1.3 1.3-1.3 3.1s1.3 3.6 1.5 3.9c.2.3 2.6 4.1 6.4 5.5 3.7 1.4 3.7.9 4.4.9.7-.1 2.2-.9 2.5-1.8.3-.9.3-1.7.2-1.9-.1-.1-.3-.2-.7-.4z" fill="#fff"/></svg></a>
        @endif
    </div>
    <button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
</header>

<main>@yield('content')</main>

<footer>
    <div class="footer-main">
        <a class="brand footer-brand" href="{{ url('/') }}"><span>AZLA</span>-STORE</a>
        <div class="footer-info">
            <span>{{ $settings->address ?? 'Centre-ville, Maroc' }}</span>
            <span>{{ $settings->phone ?? '+212 600 000 000' }}</span>
        </div>
        <nav class="footer-links">
            <a href="{{ route('nouveautes') }}">Nouveautés</a>
            <a href="{{ route('vetements') }}">Vêtements</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} {{ $storeName }}. Tous droits réservés. <span>Developed by AZ-EDDINE ERR</span></p>
        <div class="footer-social">
            @if($settings->instagram && $settings->instagram !== '#')
                <a href="{{ $settings->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
            @endif
            @if($settings->facebook && $settings->facebook !== '#')
                <a href="{{ $settings->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-3 0-5 2-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9c0-.7.3-1 1-1z" fill="currentColor"/></svg></a>
            @endif
            @if($whatsapp)
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3A13 13 0 0 0 5 22l-2 7 7-2A13 13 0 1 0 16 3z" fill="#25D366"/><path d="M22.8 18.8c-.4-.2-2.2-1.1-2.5-1.2-.4-.1-.7-.2-1 .2l-1.1 1.3c-.2.3-.5.3-.8.1-2.1-1-3.5-2.5-4.2-4.1-.2-.4 0-.7.2-.9l.7-.8c.2-.2.3-.5.4-.7.1-.2 0-.5-.1-.7l-1.2-2.8c-.3-.7-.6-.6-.9-.6h-.8c-.3 0-.7.1-1 .5-.3.4-1.3 1.3-1.3 3.1s1.3 3.6 1.5 3.9c.2.3 2.6 4.1 6.4 5.5 3.7 1.4 3.7.9 4.4.9.7-.1 2.2-.9 2.5-1.8.3-.9.3-1.7.2-1.9-.1-.1-.3-.2-.7-.4z" fill="#fff"/></svg></a>
            @endif
            @if($settings->email)
                <a href="mailto:{{ $settings->email }}" aria-label="Email"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 7l8 6 8-6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
            @endif
        </div>
    </div>
</footer>
</body>
</html>
