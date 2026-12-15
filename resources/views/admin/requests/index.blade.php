@extends('dashboard')

@section('title', 'Demandes de rendez-vous')

@section('content')
    @include('admin.requests.partials.flash')

    <div class="d-flex flex-wrap align-items-end justify-content-between mb-4" style="gap:1rem">
        <div>
            <h2 class="h4 mb-1">Demandes de rendez-vous</h2>
            <p class="text-muted mb-0">Les demandes envoyées depuis le formulaire du site.</p>
        </div>
        <form method="GET" action="{{ route('requests.index') }}" class="d-flex" style="gap:.5rem">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="input-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nom, CIN, e-mail…" style="min-width:240px">
            </div>
        </form>
    </div>

    <ul class="nav nav-tabs mb-0">
        @foreach ([
            ['pending', 'En attente'],
            ['accepted', 'Acceptées'],
            ['declined', 'Refusées'],
            ['all', 'Toutes'],
        ] as [$key, $label])
            <li class="nav-item">
                <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('requests.index', array_filter(['status' => $key, 'q' => request('q')])) }}">
                    {{ $label }}
                    @php $n = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0); @endphp
                    <span class="badge {{ $key === 'pending' && $n ? 'badge-warning-soft' : 'badge-muted' }} ml-1">{{ $n }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @if ($requests->isEmpty())
        <div class="card text-center py-5 mt-3">
            <div class="card-body">
                <span class="icon-bubble lg mb-3"><i class="fa-regular fa-envelope-open"></i></span>
                <h3 class="h6 mb-1">{{ $status === 'pending' ? 'Aucune demande en attente' : 'Aucune demande' }}</h3>
                <p class="text-muted mb-0">Les nouvelles demandes du formulaire apparaîtront ici.</p>
            </div>
        </div>
    @else
        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Spécialité</th>
                        <th>Date souhaitée</th>
                        <th>Statut</th>
                        <th>Reçue</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $req)
                        <tr>
                            <td>
                                <a href="{{ route('requests.show', $req) }}" class="font-weight-bold d-block" style="color:var(--ink)">{{ $req->name }}</a>
                                <span class="small text-muted">{{ $req->cin }} · {{ $req->phone }}</span>
                            </td>
                            <td><span class="chip">{{ $req->specialite->nom ?? '—' }}</span></td>
                            <td>{{ $req->preferred_date->locale('fr')->isoFormat('ddd D MMM YYYY') }}</td>
                            <td>@include('admin.requests.partials.status', ['req' => $req])</td>
                            <td class="text-muted small" title="{{ $req->created_at->format('d/m/Y H:i') }}">{{ $req->created_at->locale('fr')->diffForHumans() }}</td>
                            <td class="row-actions-cell">
                                <div class="dropdown row-actions">
                                    <button type="button" class="btn-kebab" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        @if ($req->isPending())
                                            <a class="dropdown-item text-success" href="{{ route('requests.show', $req) }}"><i class="fa-regular fa-calendar-check"></i>Choisir un créneau</a>
                                            <a class="dropdown-item" href="mailto:{{ $req->email }}"><i class="fa-regular fa-envelope"></i>Écrire au patient</a>
                                            <a class="dropdown-item" href="tel:{{ $req->phone }}"><i class="fa-solid fa-phone"></i>Appeler</a>
                                            <div class="dropdown-divider"></div>
                                            <button type="button" class="dropdown-item text-danger" data-toggle="modal" data-target="#declineModal"
                                                    data-action="{{ route('requests.decline', $req) }}" data-name="{{ $req->name }}">
                                                <i class="fa-solid fa-xmark"></i>Refuser
                                            </button>
                                        @else
                                            <a class="dropdown-item" href="{{ route('requests.show', $req) }}"><i class="fa-regular fa-eye"></i>Voir le détail</a>
                                            <a class="dropdown-item" href="mailto:{{ $req->email }}"><i class="fa-regular fa-envelope"></i>Écrire au patient</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">{{ $requests->links() }}</div>
    @endif

    @include('admin.requests.partials.decline-modal')
@endsection
