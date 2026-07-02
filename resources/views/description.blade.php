@extends('layouts.app')

@section('contenu')

<div class="detail-livre">
    <img src="{{ asset('images/' . $livre->image) }}" alt="{{ $livre->titre }}">

    <div>
        <h1>{{ $livre->titre }}</h1>
        <p><strong>Auteur :</strong> {{ $livre->auteur }}</p>
        <p><strong>Disponibilité :</strong> {{ $livre->disponibilite }}</p>

        <h2>Description</h2>
        <p>{{ $livre->description }}</p>

        <a href="/livres" class="bouton-description">Retour aux livres</a>
    </div>
</div>

<style>
.detail-livre{
    display:grid;
    grid-template-columns:350px 1fr;
    gap:30px;
    background:white;
    padding:30px;
    border-radius:18px;
}

.detail-livre img{
    width:100%;
    height:450px;
    object-fit:cover;
    border-radius:14px;
}

.detail-livre h1{
    color:#263b72;
    margin-bottom:15px;
}

.detail-livre p{
    line-height:1.7;
    margin-bottom:15px;
}

@media(max-width:900px){
    .detail-livre{
        grid-template-columns:1fr;
    }
}
</style>

@endsection