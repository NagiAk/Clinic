@extends('dashboard')

@section('content')
<div class="container mt-5">
    <h2>{{ $specialite->nom }}</h2>
    <button type="button" class="addbtn mb-2 p-2" data-toggle="modal" data-target="#createMedecinModal" data-specialite="{{ $specialite }}" >Add Medecin</button>
    @if($specialite->medecins->isEmpty())
        <p>No medecins found for this specialite.</p>
    @else
        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr class="text-center">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-info">
                @foreach($specialite->medecins as $medecin)
                    <tr class="text-center">
                        <td>{{ $medecin->id }}</td>
                        <td>{{ $medecin->user->name }}</td>
                        <td>{{ $medecin->user->email }}</td>
                        <td class="row-actions-cell">
                            <div class="dropdown row-actions">
                                <button type="button" class="btn-kebab" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('medecins.show', $medecin->id) }}"><i class="fa-regular fa-eye"></i>Voir le médecin</a>
                                    <button type="button" class="dropdown-item"
                                        data-toggle="modal"
                                        data-target="#editMedecinModal"
                                        data-id="{{ $medecin->id }}"
                                        data-name="{{ $medecin->user->name }}"
                                        data-email="{{ $medecin->user->email }}"
                                        data-specialite="{{ $medecin->specialite->nom }}"
                                        data-specialite_id="{{ $medecin->specialite->id }}"
                                        data-url="{{ route('medecins.update', $medecin->id) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>Modifier
                                    </button>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('medecins.destroy', $medecin->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Supprimer ce médecin ?')"><i class="fa-regular fa-trash-can"></i>Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

@include('admin.rdvs.styles.style')

@include('admin.medecins.modals.addModal')

@include('admin.medecins.modals.editModal')