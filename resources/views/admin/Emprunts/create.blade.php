@extends('admin.layouts.app')

@section('contenu')

<div class="admin-container">
    <h1>Liste des emprunts</h1>

    <a href="{{ route('admin.emprunts.create') }}" class="admin-card" style="background:#2196F3;color:#fff;text-align:center;">➕ Nouvel emprunt</a>

    <div class="grille-emprunts">
        @foreach($emprunts as $emprunt)
            <div class="carte-emprunt">
                <h3>{{ $emprunt->livre->titre }}</h3>
                <p>Emprunté par : {{ $emprunt->nom_personne }}</p>
                <p>Date emprunt : {{ $emprunt->date_emprunt }}</p>
                <p>Date retour : {{ $emprunt->date_retour }}</p>
                @if(!$emprunt->retourne)
                    <a href="{{ route('admin.emprunts.retour', $emprunt->id) }}">Marquer retour</a>
                @else
                    <span class="rendu">Rendu</span>
                @endif
            </div>
        @endforeach
        
</div>

@endsection