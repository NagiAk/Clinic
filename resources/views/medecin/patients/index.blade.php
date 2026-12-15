@extends('Mlayout')

@section('content')
<div class="container mt-5">
    <h2>My Patients</h2>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form method="post" action="{{ route('medecin.patients.index') }}" class="mb-3">
        @csrf
        @method('get')
        <div class="form-row">
            <div class="col-12 col-md-8 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control" placeholder="Search patients" value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-primary btn-block">Search</button>
            </div>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr class="text-center">
                    <th>Name</th>
                    <th>Email</th>
                    <th>CIN</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-info">
                @forelse ($patients as $patient)
                    <tr class="text-center">
                        <td>{{ $patient->nom }} {{ $patient->prenom }}</td>
                        <td>{{ $patient->email }}</td>
                        <td>{{ $patient->cin }}</td>
                        <td>{{ $patient->phone }}</td>
                        <td class="row-actions-cell">
                            <div class="dropdown row-actions">
                                <button type="button" class="btn-kebab" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('medecin.patients.show', $patient->id) }}"><i class="fa-regular fa-eye"></i>Voir la fiche</a>
                                    <a class="dropdown-item" href="{{ route('medecin.patients.edit', $patient->id) }}"><i class="fa-regular fa-pen-to-square"></i>Modifier</a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('medecin.patients.destroy', $patient->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Supprimer ce patient ?')"><i class="fa-regular fa-trash-can"></i>Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No patients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
