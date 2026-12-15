@include('partials.app-shell', [
    'roleLabel' => 'Administration',
    'homeUrl' => route('dashboard'),
    'profileUrl' => route('profile.show'),
    'navItems' => [
        [route('dashboard'), 'fa-solid fa-chart-pie', 'Tableau de bord', 'admin/dashboard'],
        [route('requests.index'), 'fa-regular fa-envelope', 'Demandes reçues', 'admin/demandes*', \App\Models\AppointmentRequest::pending()->count()],
        [url('admin/rdvs'), 'fa-regular fa-calendar-check', 'Rendez-vous', 'admin/rdvs*'],
        [url('admin/patients'), 'fa-solid fa-user-injured', 'Patients', 'admin/patients*'],
        [url('admin/specialites'), 'fa-solid fa-stethoscope', 'Spécialités & médecins', 'admin/specialites*'],
        [url('admin/schedule'), 'fa-regular fa-clock', 'Plannings', 'admin/schedule*'],
    ],
])
