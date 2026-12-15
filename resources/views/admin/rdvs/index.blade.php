@extends('dashboard')

@section('content')

<div class="container mt-5">
    <h2>Appointments</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ol>
                @foreach ($errors->all() as $error)
                    <li type="N">{{ $error }}</li>
                @endforeach
            </ol>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('rdvs.index') }}" method="GET" class="mb-3">
        @csrf
        <div class="form-row">
            <div class="form-group col-md-3">
                <label for="date_filter">Filter by Date:</label>
                <input type="date" class="form-control" id="date_filter" name="date_filter" value="{{ request('date_filter') }}">
            </div>
            <div class="form-group col-md-3">
                <label for="status_filter">Filter by Status:</label>
                <select name="etat_de_rdv" id="status_filter" class="form-control">
                    <option value="">All</option>
                    <option value="encour" {{ request('etat_de_rdv') === 'encour' ? 'selected' : '' }}>Encour</option>
                    <option value="realise" {{ request('etat_de_rdv') === 'realise' ? 'selected' : '' }}>Realized</option>
                    <option value="annuler" {{ request('etat_de_rdv') === 'annuler' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="specialite_filter">Filter by Specialty:</label>
                <select name="specialite_filter" id="specialite_filter" class="form-control">
                    <option value="">All</option>
                    @foreach($specialites as $specialite)
                        <option value="{{ $specialite->id }}" {{ request('specialite_filter') == $specialite->id ? 'selected' : '' }}>{{ $specialite->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="medecin_filter">Filter by Medecin:</label>
                <select name="medecin_filter" id="medecin_filter" class="form-control">
                    <option value="">All</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <button type="submit" class="btn custom-btn filter">Filter</button>
            </div>
        </div>
    </form>
    
    <button type="button" class="btn addbtn custom-btn mb-2" data-toggle="modal" data-target="#createRdvModal">Add New</button>
    
    @empty($rdvs)
        <div>Empty</div>                
    @endempty
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr class="text-center">
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Medecin</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>        
            <tbody class="table-info">
                @foreach ($rdvs as $rdv)
                    <tr class="text-center">
                        <td>{{ $rdv->id }}</td>
                        <td>{{ $rdv->patient->nom }} {{ $rdv->patient->prenom }}</td>
                        <td>Dr. {{ $rdv->medecin->user->name }}</td>
                        <td>{{ $rdv->schedule->date }}</td>
                        <td>{{ $rdv->schedule->time }}</td>
                        <td>
                            <div class="p-0 rounded {{ $rdv->etat_de_rdv === 'realise' ? 'bg-success text-white' : ($rdv->etat_de_rdv === 'annuler' ? 'bg-danger text-white' : 'bg-orange text-white') }}">
                                {{ $rdv->etat_de_rdv }}
                            </div>
                        </td>
                        <td class="row-actions-cell">
                            @if ($rdv->etat_de_rdv === 'encour')
                            <div class="dropdown row-actions">
                                <button type="button" class="btn-kebab" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <button type="button" class="dropdown-item edit-btn" data-toggle="modal" data-target="#editRdvModal"
                                            data-id="{{ $rdv->id }}"
                                            data-patient="{{ $rdv->patient_id }}"
                                            data-specialite="{{ $rdv->medecin->specialite->id }}"
                                            data-medecin="{{ $rdv->medecin_id }}"
                                            data-schedule="{{ $rdv->schedule->date }} {{ $rdv->schedule->time }}">
                                        <i class="fa-regular fa-pen-to-square"></i>Modifier
                                    </button>
                                    <form action="{{ route('rdvs.updateEtat', $rdv->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="etat_de_rdv" value="realise">
                                        <button type="submit" class="dropdown-item text-success"><i class="fa-solid fa-check"></i>Marquer comme réalisé</button>
                                    </form>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('rdvs.updateEtat', $rdv->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="etat_de_rdv" value="annuler">
                                        <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-xmark"></i>Annuler le rendez-vous</button>
                                    </form>
                                </div>
                            </div>
                            @else
                                <span class="row-actions"><span class="no-actions">—</span></span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $rdvs->links() }}
        </div>
    </div>
</div>
{{-- Style --}}
@include('admin.rdvs.styles.style')

<!-- Add Appointment Modal -->
@include('admin.rdvs.modals.addModal')


{{-- Edit Modal --}}
@if($rdvs->count()>0)
     @include('admin.rdvs.modals.editModal')
@endif()
   
    




@endsection
