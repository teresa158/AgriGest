@extends('layouts.app')

@section('title', 'Détails de la parcelle')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Détails de la parcelle : {{ $parcelle->nom }}</h4>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush mb-4">
            <li class="list-group-item"><strong>ID :</strong> {{ $parcelle->id }}</li>
            <li class="list-group-item"><strong>Nom :</strong> {{ $parcelle->nom }}</li>
            <li class="list-group-item"><strong>Culture :</strong> {{ $parcelle->culture }}</li>
            <li class="list-group-item"><strong>Superficie :</strong> {{ $parcelle->superficie }} hectares</li>
            <li class="list-group-item">
                <!-- On utilise Carbon, un super outil de Laravel, pour formater la date -->
                <strong>Date de plantation :</strong> {{ \Carbon\Carbon::parse($parcelle->date_plantation)->format('d/m/Y') }}
            </li>
            <li class="list-group-item">
                <strong>Statut :</strong> 
                <span class="badge bg-{{ $parcelle->statut == 'Active' ? 'success' : ($parcelle->statut == 'En repos' ? 'warning' : 'secondary') }}">
                    {{ $parcelle->statut }}
                </span>
            </li>
        </ul>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('parcelles.index') }}" class="btn btn-secondary">Retour à la liste</a>
            <a href="{{ route('parcelles.edit', $parcelle) }}" class="btn btn-warning">Modifier cette parcelle</a>
        </div>
    </div>
</div>
@endsection
