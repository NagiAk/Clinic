@extends('Mlayout')

@section('content')
<div class="container mt-5">
    <h2>{{ Auth::user()->name }} Appointments</h2>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form method="post" action="{{ route('medecin.rdvs.index') }}" class="mb-3">
        @csrf
        @method('get')
        <div class="form-row align-items-center">
            <div class="col-12 col-md-3 mb-2 mb-md-0">
                <label class="sr-only" for="date_filter">Date</label>
                <input type="date" class="form-control" id="date_filter" name="date_filter" value="{{ request('date_filter') }}">
            </div>
            <div class="col-12 col-md-3 mb-2 mb-md-0">
                <label class="sr-only" for="etat_de_rdv">Status</label>
                <select class="form-control" id="etat_de_rdv" name="etat_de_rdv">
                    <option value="">All Statuses</option>
                    <option value="encour" {{ request('etat_de_rdv') == 'encour' ? 'selected' : '' }}>En cours</option>
                    <option value="annuler" {{ request('etat_de_rdv') == 'annuler' ? 'selected' : '' }}>Annulé</option>
                    <option value="realise" {{ request('etat_de_rdv') == 'realise' ? 'selected' : '' }}>Réalisé</option>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary btn-block">Filter</button>
            </div>
        </div>
    </form>
    <a href="{{ route('medecin.rdvs.create') }}" class="btn btn-outline-success mb-3">Add New</a>

    @if($rdvs->isEmpty())
        <p>No appointments found.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark" >
                    <tr class="text-center">
                        <th>Patient Name</th>
                        <th>Patient Email</th>
                        <th>Appointment Date</th>
                        <th>Status</th>
                        <th>Actions</th> 
                    </tr>
                </thead>
                <tbody class="table-info">
                    @foreach ($rdvs as $rdv)
                        <tr class="text-center">
                            <td>{{ $rdv->patient->nom }} {{ $rdv->patient->prenom }}</td>
                            <td>{{ $rdv->patient->email }}</td>
                            <td>{{ $rdv->schedule->date }} {{ $rdv->schedule->time }}</td>
                            <td>
                                <div class="p-0 rounded {{ $rdv->etat_de_rdv === 'realise' ? 'bg-success text-white' : ($rdv->etat_de_rdv === 'annuler' ? 'bg-danger text-white' : 'bg-orange text-white') }}">
                                    {{ $rdv->etat_de_rdv }}
                                </div>
                            </td>
                            <td class="row-actions-cell">
                            <div class="dropdown row-actions">
                                <button type="button" class="btn-kebab" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('medecin.rdvs.downloadPdf', $rdv->id) }}"><i class="fa-regular fa-file-pdf"></i>Télécharger le PDF</a>
                                    @if ($rdv->etat_de_rdv === 'encour')
                                        <a class="dropdown-item" href="{{ route('medecin.rdvs.edit', $rdv->id) }}"><i class="fa-regular fa-pen-to-square"></i>Modifier</a>
                                        <form action="{{ route('medecin.rdvs.updateEtat', $rdv->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="etat_de_rdv" value="realise">
                                            <button type="submit" class="dropdown-item text-success"><i class="fa-solid fa-check"></i>Marquer comme réalisé</button>
                                        </form>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('medecin.rdvs.updateEtat', $rdv->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="etat_de_rdv" value="annuler">
                                            <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-xmark"></i>Annuler le rendez-vous</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
