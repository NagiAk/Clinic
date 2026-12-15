@include('partials.app-shell', [
    'roleLabel' => 'Espace médecin',
    'homeUrl' => route('medecin.rdvs.index'),
    'profileUrl' => route('medecin.profile.show'),
    'navItems' => [
        [route('medecin.rdvs.index'), 'fa-regular fa-calendar-check', 'Mes rendez-vous', 'medecin/rdvs*'],
        [route('medecin.patients.index'), 'fa-solid fa-user-injured', 'Mes patients', 'medecin/patients*'],
        [route('medecin.schedule.index'), 'fa-regular fa-clock', 'Mon planning', 'medecin/schedule*'],
        [route('medecin.profile.show'), 'fa-regular fa-user', 'Mon profil', 'medecin/profile*'],
    ],
])
