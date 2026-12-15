@extends('dashboard')

@section('title', 'Tableau de bord')

@section('content')
    @php
        [$realise, $annule, $encours] = $rdvStatus;
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:1rem">
        <div>
            <h2 class="h4 mb-1">Bonjour, {{ Auth::user()->name }}</h2>
            <p class="text-muted mb-0">Voici l'activité de la clinique aujourd'hui.</p>
        </div>
        <div class="d-flex flex-wrap" style="gap:.5rem">
            <a href="{{ route('requests.index') }}" class="btn btn-outline-secondary"><i class="fa-regular fa-envelope"></i>Demandes reçues @if ($pendingRequests)<span class="badge badge-warning-soft ml-1">{{ $pendingRequests }}</span>@endif</a>
            <a href="{{ url('admin/rdvs') }}" class="btn btn-primary"><i class="fa-regular fa-calendar-plus"></i>Rendez-vous</a>
        </div>
    </div>

    <div class="row">
        @foreach ([
            ['fa-solid fa-user-injured', '', $patientsCount, 'Patients', url('admin/patients')],
            ['fa-regular fa-calendar-check', 'sand', $rdvsCount, 'Rendez-vous au total', url('admin/rdvs')],
            ['fa-regular fa-hourglass-half', '', $encours, 'Rendez-vous en cours', url('admin/rdvs?etat_de_rdv=encour')],
            ['fa-solid fa-user-doctor', 'sand', $medecinsCount, 'Médecins', url('admin/specialites')],
        ] as [$icon, $tone, $value, $label, $href])
            <div class="col-sm-6 col-xl-3 mb-4">
                <a href="{{ $href }}" class="stat text-decoration-none">
                    <span class="icon-bubble lg {{ $tone }}"><i class="{{ $icon }}"></i></span>
                    <div>
                        <div class="v">{{ $value }}</div>
                        <div class="l">{{ $label }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Prochains rendez-vous</span>
                    <a href="{{ url('admin/rdvs') }}" class="small font-weight-bold">Tout voir</a>
                </div>
                @if ($upcoming->isEmpty())
                    <div class="card-body text-center text-muted py-5">
                        <span class="icon-bubble lg mb-3"><i class="fa-regular fa-calendar"></i></span>
                        <p class="mb-0">Aucun rendez-vous à venir.</p>
                    </div>
                @else
                    <div class="table-responsive" style="border:0;box-shadow:none;border-radius:0 0 var(--radius) var(--radius)">
                        <table class="table">
                            <thead>
                                <tr><th>Patient</th><th>Médecin</th><th>Date</th><th>Heure</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($upcoming as $rdv)
                                    <tr>
                                        <td class="font-weight-bold" style="color:var(--ink)">{{ $rdv->patient->prenom ?? '' }} {{ $rdv->patient->nom ?? '' }}</td>
                                        <td>Dr {{ $rdv->medecin->user->name ?? '—' }}</td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($rdv->schedule->date)->locale('fr')->isoFormat('ddd D MMM') }}</td>
                                        <td><span class="chip">{{ \Illuminate\Support\Str::of($rdv->schedule->time)->substr(0, 5) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header">Statut des rendez-vous</div>
                <div class="card-body">
                    <div style="position:relative;height:200px">
                        <canvas id="rdvStatusChart" aria-label="Répartition des rendez-vous par statut" role="img"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0 mt-4">
                        @foreach ([['En cours', $encours, 'var(--warning)'], ['Réalisés', $realise, 'var(--success)'], ['Annulés', $annule, 'var(--danger)']] as [$l, $n, $c])
                            <li class="d-flex align-items-center justify-content-between py-1">
                                <span><span class="d-inline-block rounded-circle mr-2" style="width:10px;height:10px;background:{{ $c }}"></span>{{ $l }}</span>
                                <strong style="color:var(--ink)">{{ $n }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span>Spécialités</span>
            <a href="{{ url('admin/specialites') }}" class="small font-weight-bold">Gérer</a>
        </div>
        <div class="card-body">
            @forelse ($specialites as $sp)
                <a href="{{ route('specialites.show', $sp) }}" class="chip mr-2 mb-2">{{ $sp->nom }} · {{ $sp->medecins_count }} médecin{{ $sp->medecins_count > 1 ? 's' : '' }}</a>
            @empty
                <p class="text-muted mb-0">Aucune spécialité pour l'instant.</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var css = getComputedStyle(document.documentElement);
        var color = function (v) { return css.getPropertyValue(v).trim(); };
        var data = [{{ $encours }}, {{ $realise }}, {{ $annule }}];
        var empty = data.every(function (n) { return n === 0; });

        new Chart(document.getElementById('rdvStatusChart'), {
            type: 'doughnut',
            data: {
                labels: ['En cours', 'Réalisés', 'Annulés'],
                datasets: [{
                    data: empty ? [1] : data,
                    backgroundColor: empty ? [color('--line')] : [color('--warning'), color('--success'), color('--danger')],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                cutout: '72%',
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: !empty } }
            }
        });
    });
</script>
@endpush
