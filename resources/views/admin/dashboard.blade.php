
@extends('admin.layouts.app')

@section('contenu')

<div class="titre-dashboard">
    <img
        src="{{ asset('images/img2.jpeg') }}"
        alt="Logo Bibliothèque Roulante"
    >

    <h1>Tableau de bord</h1>
</div>

<div class="cartes-stats">

    <div class="carte-stat">
        <h2>{{ $nombreLivres }}</h2>
        <p>Total livres</p>
    </div>

   <a
        href="{{ route('admin.livres.disponibles') }}"
        class="lien-carte-stat"
    >
        <div class="carte-stat">
            <h2>{{ $livresDisponibles }}</h2>
            <p>Livres disponibles</p>
        </div>
    </a>

   <a
        href="{{ route('admin.livres.indisponibles') }}"
        class="lien-carte-stat"
    >
        <div class="carte-stat">
            <h2>{{ $livresIndisponibles }}</h2>
            <p>Livres indisponibles</p>
        </div>
    </a>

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
.titre-dashboard{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:14px;
    margin-bottom:30px;
}

.titre-dashboard img{
    width:48px;
    height:48px;
    min-width:48px;
    object-fit:cover;
    border-radius:12px;
    box-shadow:0 7px 18px rgba(38,59,114,.15);
}

.titre-dashboard h1{
    margin:0;
    color:#263b72;
    font-size:clamp(27px,4vw,42px);
}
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
        box-shadow: 0 8px 7px 3px rgb(200 176 231);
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
.lien-carte-stat{
    display:block;
    color:inherit;
    text-decoration:none;
    min-width:0;
}

.lien-carte-stat .carte-stat{
    cursor:pointer;
    transition:
        transform .25s ease,
        box-shadow .25s ease;
}

.lien-carte-stat:hover .carte-stat{
    transform:translateY(-5px);
    box-shadow:0 16px 32px rgba(38,59,114,.16);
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