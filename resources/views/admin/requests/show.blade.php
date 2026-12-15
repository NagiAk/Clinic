@extends('dashboard')

@section('title', 'Demande de rendez-vous')

@section('content')
    @include('admin.requests.partials.flash')

    <a href="{{ route('requests.index') }}" class="small font-weight-bold d-inline-flex align-items-center mb-3"><i class="fa-solid fa-arrow-left mr-2"></i>Toutes les demandes</a>

    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:1rem">
        <div class="d-flex align-items-center" style="gap:.75rem">
            <h2 class="h4 mb-0">{{ $req->name }}</h2>
            @include('admin.requests.partials.status', ['req' => $req])
        </div>
        <span class="text-muted small">Reçue {{ $req->created_at->locale('fr')->diffForHumans() }} · {{ $req->created_at->format('d/m/Y à H:i') }}</span>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">Demande</div>
                <div class="card-body pt-2">
                    <ul class="info-list">
                        <li><span class="icon-bubble"><i class="fa-regular fa-id-card"></i></span><div><div class="k">CIN</div><div class="v">{{ $req->cin }}</div></div></li>
                        <li><span class="icon-bubble"><i class="fa-regular fa-envelope"></i></span><div><div class="k">E-mail</div><a class="v" href="mailto:{{ $req->email }}">{{ $req->email }}</a></div></li>
                        <li><span class="icon-bubble"><i class="fa-solid fa-phone"></i></span><div><div class="k">Téléphone</div><a class="v" href="tel:{{ $req->phone }}">{{ $req->phone }}</a></div></li>
                        <li><span class="icon-bubble"><i class="fa-solid fa-stethoscope"></i></span><div><div class="k">Spécialité</div><div class="v">{{ $req->specialite->nom ?? '—' }}</div></div></li>
                        <li><span class="icon-bubble sand"><i class="fa-regular fa-calendar"></i></span><div><div class="k">Date souhaitée</div><div class="v">{{ $req->preferred_date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</div></div></li>
                    </ul>
                    @if ($existingPatient)
                        <div class="alert alert-info small mb-0 mt-2">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            Patient déjà connu : <strong>{{ $existingPatient->prenom }} {{ $existingPatient->nom }}</strong>. Le rendez-vous sera ajouté à sa fiche.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            @if ($req->isPending())
                <form method="POST" action="{{ route('requests.accept', $req) }}" class="card">
                    @csrf
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span>Choisir un créneau</span>
                        <span class="small text-muted font-weight-normal">{{ $slots->count() }} créneau{{ $slots->count() > 1 ? 'x' : '' }} libre{{ $slots->count() > 1 ? 's' : '' }} sur 3 semaines</span>
                    </div>
                    <div class="card-body">
                        @if ($slots->isEmpty())
                            <div class="text-center py-4">
                                <span class="icon-bubble lg sand mb-3"><i class="fa-regular fa-calendar-xmark"></i></span>
                                <h3 class="h6 mb-1">Aucun créneau libre</h3>
                                <p class="text-muted mb-3">Aucun médecin en {{ $req->specialite->nom ?? 'cette spécialité' }} n'a de créneau libre dans les 3 semaines suivant la date souhaitée.</p>
                                <a href="{{ route('schedule.generate') }}" class="btn btn-outline-primary btn-sm"><i class="fa-regular fa-clock"></i>Ajouter des créneaux</a>
                            </div>
                        @else
                            <p class="text-muted small mb-3">Le premier créneau disponible est présélectionné.</p>
                            @foreach ($slotsByDay as $day => $daySlots)
                                <div class="slot-day">
                                    <div class="slot-day-label">{{ \Illuminate\Support\Carbon::parse($day)->locale('fr')->isoFormat('dddd D MMMM') }}
                                        @if ($day === $req->preferred_date->toDateString())<span class="chip sand ml-2">Date souhaitée</span>@endif
                                    </div>
                                    <div class="slot-grid">
                                        @foreach ($daySlots as $slot)
                                            <label class="slot">
                                                <input type="radio" name="schedule_id" value="{{ $slot->id }}" {{ (old('schedule_id') ? old('schedule_id') == $slot->id : $loop->parent->first && $loop->first) ? 'checked' : '' }}>
                                                <span class="slot-body">
                                                    <span class="slot-time">{{ substr($slot->time, 0, 5) }}</span>
                                                    <span class="slot-doc">Dr {{ $slot->medecin->user->name ?? '—' }}</span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center" style="gap:.5rem">
                        <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#declineModal"
                                data-action="{{ route('requests.decline', $req) }}" data-name="{{ $req->name }}">
                            <i class="fa-solid fa-xmark"></i>Refuser
                        </button>
                        <button type="submit" class="btn btn-primary" {{ $slots->isEmpty() ? 'disabled' : '' }}>
                            <i class="fa-solid fa-check"></i>Confirmer le rendez-vous
                        </button>
                    </div>
                </form>
            @elseif ($req->status === 'accepted')
                <div class="card">
                    <div class="card-header">Rendez-vous confirmé</div>
                    <div class="card-body">
                        @if ($req->rdv)
                            <div class="d-flex align-items-center mb-3" style="gap:1rem">
                                <span class="icon-bubble lg"><i class="fa-regular fa-calendar-check"></i></span>
                                <div>
                                    <div class="font-weight-bold" style="color:var(--ink);font-size:1.1rem">
                                        {{ \Illuminate\Support\Carbon::parse($req->rdv->schedule->date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }} à {{ substr($req->rdv->schedule->time, 0, 5) }}
                                    </div>
                                    <div class="text-muted">Dr {{ $req->rdv->medecin->user->name ?? '—' }}</div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted">Le rendez-vous lié a été supprimé depuis.</p>
                        @endif
                        <p class="small text-muted mb-0">Acceptée par {{ $req->handler->name ?? '—' }} le {{ $req->handled_at?->format('d/m/Y à H:i') }}.</p>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-header">Demande refusée</div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Motif :</strong> {{ $req->decline_reason ?: 'Aucun motif indiqué.' }}</p>
                        <p class="small text-muted mb-0">Refusée par {{ $req->handler->name ?? '—' }} le {{ $req->handled_at?->format('d/m/Y à H:i') }}.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('admin.requests.partials.decline-modal')
@endsection
