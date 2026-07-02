
@extends('admin.layouts.app')

@section('contenu')

<h1 class="titre-page">📊 Tableau de bord</h1>

<div class="cartes-stats">

    <div class="carte-stat">
        <h2>{{ $nombreLivres }}</h2>
        <p>Total livres</p>
    </div>

    <div class="carte-stat">
        <h2>{{ $livresDisponibles }}</h2>
        <p>Livres disponibles</p>
    </div>

    <div class="carte-stat">
        <h2>{{ $livresIndisponibles }}</h2>
        <p>Livres indisponibles</p>
    </div>

</div>

<div class="actions-rapides">
    <a href="{{ route('admin.livres.create') }}">➕ Ajouter un livre</a>
    <a href="{{ route('admin.livres.index') }}">📚 Gérer les livres</a>
    <a href="{{ route('admin.horaires.index') }}">📅 Voir planning</a>
</div>

<section class="derniers-livres">

    <h2>📖 Derniers livres ajoutés</h2>

    @foreach($derniersLivres as $livre)
        <div class="ligne-livre">
            <span>{{ $livre->titre }}</span>
            <small>{{ $livre->disponibilite }}</small>
        </div>
    @endforeach

</section>

<style>
.titre-page{
    text-align:center;
    margin-bottom:30px;
    color:#263b72;
}

.cartes-stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
    margin-bottom:30px;
}

.carte-stat{
    background:white;
    padding:30px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.carte-stat h2{
    font-size:42px;
    color:#e56cab;
}

.carte-stat p{
    color:#263b72;
    font-weight:bold;
}

.actions-rapides{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    justify-content:center;
    margin-bottom:35px;
}

.actions-rapides a{
    background:#263b72;
    color:white;
    text-decoration:none;
    padding:13px 20px;
    border-radius:10px;
    font-weight:bold;
}

.derniers-livres{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.derniers-livres h2{
    color:#263b72;
    margin-bottom:20px;
}

.ligne-livre{
    display:flex;
    justify-content:space-between;
    padding:15px;
    border-bottom:1px solid #eee;
}

.ligne-livre small{
    background:#fdebf6;
    color:#8b3d67;
    padding:6px 12px;
    border-radius:20px;
}

@media(max-width:700px){
    .ligne-livre{
        flex-direction:column;
        gap:8px;
    }
}
</style>

@endsection