<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') · @endif{{ config('clinic.name') }}</title>
    <meta name="description" content="Clinique moderne au cœur de Fès : consultations, spécialistes et prise de rendez-vous en ligne.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @stack('styles')
</head>

<body>
<div class="site">
    <header class="site-header" id="siteHeader">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}" aria-label="{{ config('clinic.name') }} — accueil">
                    <img src="{{ asset('akira_logo.png') }}" alt="{{ config('clinic.name') }}">
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#siteNav"
                        aria-controls="siteNav" aria-expanded="false" aria-label="Ouvrir le menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="collapse navbar-collapse" id="siteNav">
                    <ul class="navbar-nav site-nav mx-auto">
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.index') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('doctors.index') ? 'active' : '' }}" href="{{ route('doctors.index') }}">Médecins</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('about.index') ? 'active' : '' }}" href="{{ route('about.index') }}">À propos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact.index') ? 'active' : '' }}" href="{{ route('contact.index') }}">Contact</a></li>
                    </ul>
                    <div class="header-actions d-flex align-items-center flex-wrap" style="gap:.5rem">
                        @guest
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('login') }}"><i class="fa-regular fa-user"></i>Espace pro</a>
                        @endguest
                        @auth
                            @if(Auth::user()->role == 'admin')
                                <a class="btn btn-outline-secondary btn-sm" href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge"></i>Tableau de bord</a>
                            @elseif(Auth::user()->role == 'medecin')
                                <a class="btn btn-outline-secondary btn-sm" href="{{ route('medecin.rdvs.index') }}"><i class="fa-solid fa-stethoscope"></i>Mon espace</a>
                            @endif
                        @endauth
                        <a class="btn btn-primary btn-sm" href="{{ route('form') }}"><i class="fa-regular fa-calendar-check"></i>Prendre rendez-vous</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <span class="brand-badge"><img src="{{ asset('akira_logo.png') }}" alt="{{ config('clinic.name') }}"></span>
                    <p class="mt-3 mb-0" style="max-width:320px">Une clinique moderne au cœur de Fès, avec des spécialistes à votre écoute et la prise de rendez-vous en ligne.</p>
                </div>
                <div class="col-6 col-lg-2 offset-lg-1 mb-4 mb-lg-0">
                    <h4>Clinique</h4>
                    <ul>
                        <li><a href="{{ route('services.index') }}">Services</a></li>
                        <li><a href="{{ route('doctors.index') }}">Nos médecins</a></li>
                        <li><a href="{{ route('about.index') }}">À propos</a></li>
                        <li><a href="{{ route('form') }}">Rendez-vous</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2 mb-4 mb-lg-0">
                    <h4>Informations</h4>
                    <ul>
                        <li><a href="{{ route('terms.index') }}">Conditions d'utilisation</a></li>
                        <li><a href="{{ route('health.index') }}">Données de santé</a></li>
                        <li><a href="{{ route('login') }}">Espace professionnel</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h4>Nous contacter</h4>
                    <ul>
                        <li><i class="fa-solid fa-location-dot mr-2"></i>{{ config('clinic.address') }}</li>
                        <li><i class="fa-solid fa-phone mr-2"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', config('clinic.phone')) }}">{{ config('clinic.phone') }}</a></li>
                        <li><i class="fa-regular fa-envelope mr-2"></i><a href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="bottom d-flex flex-column flex-md-row justify-content-between">
                <span>© {{ date('Y') }} {{ config('clinic.name') }}. Tous droits réservés.</span>
                <span>Fès, Maroc</span>
            </div>
        </div>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    (function () {
        var header = document.getElementById('siteHeader');
        var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 8); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        var items = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el) { io.observe(el); });
    })();
</script>
@stack('scripts')
</body>
</html>
