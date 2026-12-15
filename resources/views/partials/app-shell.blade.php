{{--
    Shared shell for the admin and doctor areas.
    Expects: $navItems = [[url, icon, label, activePattern], ...], $homeUrl, $roleLabel, $profileUrl
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') · @endif{{ $roleLabel }} · {{ config('clinic.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @stack('styles')
</head>
<body class="app">
@auth
    @php
        $user = Auth::user();
        $initials = collect(explode(' ', $user->name))->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
        $activeItem = collect($navItems)->first(fn ($item) => request()->is($item[3]));
        $pageTitle = $activeItem[2] ?? 'Tableau de bord';
    @endphp

    <aside class="app-sidebar" id="appSidebar">
        <div class="brand">
            <a href="{{ $homeUrl }}"><img src="{{ asset('akira_logo.png') }}" alt="{{ config('clinic.name') }}"></a>
        </div>
        <div class="nav-section">{{ $roleLabel }}</div>
        <nav class="side-nav">
            @foreach ($navItems as $item)
                @php [$href, $icon, $label, $pattern] = $item; $count = $item[4] ?? 0; @endphp
                <a href="{{ $href }}" class="{{ request()->is($pattern) ? 'active' : '' }}">
                    <i class="{{ $icon }}"></i><span>{{ $label }}</span>
                    @if ($count)<span class="count">{{ $count }}</span>@endif
                </a>
            @endforeach
        </nav>
        <div class="side-foot">
            <div class="dropdown dropup">
                <a href="#" class="user-chip text-decoration-none" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="av">
                        @if (!empty($user->image))
                            <img src="{{ asset('storage/' . $user->image) }}" alt="">
                        @else
                            {{ mb_strtoupper($initials) }}
                        @endif
                    </span>
                    <span class="flex-grow-1 overflow-hidden">
                        <span class="nm d-block text-truncate">{{ $user->name }}</span>
                        <span class="rl d-block">{{ $roleLabel }}</span>
                    </span>
                    <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                </a>
                <div class="dropdown-menu w-100">
                    <a class="dropdown-item" href="{{ $profileUrl }}"><i class="fa-regular fa-user mr-2"></i>Mon profil</a>
                    <a class="dropdown-item" href="{{ route('home') }}"><i class="fa-solid fa-globe mr-2"></i>Voir le site</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        @method('delete')
                        <button class="dropdown-item text-danger" type="submit"><i class="fa-solid fa-arrow-right-from-bracket mr-2"></i>Se déconnecter</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>
    <div class="app-backdrop" id="appBackdrop"></div>

    <div class="app-main">
        <header class="app-topbar">
            <button class="menu-btn" id="menuBtn" type="button" aria-label="Ouvrir le menu"><i class="fa-solid fa-bars"></i></button>
            <h1 class="title">@yield('title', $pageTitle ?? 'Tableau de bord')</h1>
            <div class="ml-auto d-none d-sm-flex align-items-center" style="gap:.5rem">
                <span class="text-muted small font-weight-bold">{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
            </div>
        </header>
        <div class="app-content">
            @yield('content')
        </div>
    </div>
@endauth

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    (function () {
        var sidebar = document.getElementById('appSidebar');
        var backdrop = document.getElementById('appBackdrop');
        var btn = document.getElementById('menuBtn');
        if (!sidebar || !btn) return;
        var toggle = function (open) {
            sidebar.classList.toggle('open', open);
            backdrop.classList.toggle('show', open);
        };
        btn.addEventListener('click', function () { toggle(!sidebar.classList.contains('open')); });
        backdrop.addEventListener('click', function () { toggle(false); });
    })();

    // Row action menus live inside horizontally scrolling tables; position them
    // fixed so the table's overflow does not clip them.
    (function () {
        if (!window.jQuery || !jQuery.fn.dropdown) return;
        jQuery('.row-actions [data-toggle="dropdown"]').dropdown({
            boundary: 'window',
            popperConfig: { positionFixed: true }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
