@extends('layouts.app')

@section('title', 'Liste des parcelles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Liste des Parcelles</h2>
    <!-- Bouton pour ajouter (US2) -->
    <a href="{{ route('parcelles.create') }}" class="btn btn-primary">Ajouter une parcelle</a>
</div>

<!-- Message de succès après un ajout/modification/suppression -->
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Culture</th>
                    <th>Superficie (ha)</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- On boucle sur toutes les parcelles --}}
                @forelse ($parcelles as $parcelle)
                    <tr>
                        <td>{{ $parcelle->id }}</td>
                        <td>{{ $parcelle->nom }}</td>
                        <td>{{ $parcelle->culture }}</td>
                        <td>{{ $parcelle->superficie }}</td>
                        <td>
                            {{-- Petit badge couleur selon le statut --}}
                            <span class="badge bg-{{ $parcelle->statut == 'Active' ? 'success' : ($parcelle->statut == 'En repos' ? 'warning' : 'secondary') }}">
                                {{ $parcelle->statut }}
                            </span>
                        </td>
                        <td>
                            {{-- Boutons d'actions avec Icônes --}}
                            <a href="{{ route('parcelles.show', $parcelle) }}" class="btn btn-sm btn-info text-white" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            
                            <a href="{{ route('parcelles.edit', $parcelle) }}" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            
                            {{-- Formulaire de suppression --}}
                            <form action="{{ route('parcelles.destroy', $parcelle) }}" method="POST" class="d-inline" onsubmit="return confirm('Es-tu sûr de vouloir supprimer cette parcelle ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    {{-- Si le tableau $parcelles est vide --}}
                    <tr>
                        <td colspan="6" class="text-center">Aucune parcelle trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
