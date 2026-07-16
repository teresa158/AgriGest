@extends('layouts.app')

@section('title', 'Créer une parcelle')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Ajouter une nouvelle parcelle</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('parcelles.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la parcelle</label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" placeholder="Ex: Champ Nord" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="culture" class="form-label">Culture</label>
                <input type="text" name="culture" id="culture" class="form-control @error('culture') is-invalid @enderror" value="{{ old('culture') }}" placeholder="Ex: Blé, Maïs, Pommes de terre" required>
                @error('culture')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="superficie" class="form-label">Superficie (en hectares)</label>
                <input type="number" step="0.01" name="superficie" id="superficie" class="form-control @error('superficie') is-invalid @enderror" value="{{ old('superficie') }}" placeholder="Ex: 2.55" required>
                @error('superficie')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="date_plantation" class="form-label">Date de plantation</label>
                <input type="date" name="date_plantation" id="date_plantation" class="form-control @error('date_plantation') is-invalid @enderror" value="{{ old('date_plantation') }}" required>
                @error('date_plantation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <select name="statut" id="statut" class="form-select @error('statut') is-invalid @enderror" required>
                    <option value="" disabled {{ old('statut') === null ? 'selected' : '' }}>-- Sélectionner un statut --</option>
                    <option value="Active" {{ old('statut') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="En repos" {{ old('statut') == 'En repos' ? 'selected' : '' }}>En repos</option>
                    <option value="Récoltée" {{ old('statut') == 'Récoltée' ? 'selected' : '' }}>Récoltée</option>
                </select>
                @error('statut')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('parcelles.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Créer la parcelle</button>
            </div>
        </form>
    </div>
</div>
@endsection