@extends('layouts.app')

@section('contenu')


<h1 style="text-align:center;margin-bottom:30px;">
    📚 Notre Catalogue
</h1>

<form class="formulaire-recherche" action="/livres" method="GET">
    <input 
        type="text" 
        name="recherche" 
        placeholder="Rechercher par titre ou auteur..."
        value="{{ $recherche ?? '' }}"
    >

    <button type="submit">Rechercher</button>
</form>
<div class="grille-livres">
    @foreach($livres as $livre)

    <div class="carte-livre">

        <img src="{{ asset('images/'.$livre->image) }}" alt="{{ $livre->titre}}">

        <h3>{{ $livre->titre }}</h3>

        <p>{{ $livre->auteur }}</p>

        <a href="{{route('livres.show' , $livre->id )}}" class="bouton-description">Voir description</a>

    </div>

@endforeach
    <!--
    <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre1.jpeg') }}" alt="Livre1">
            <h3>Le Jardin Secret</h3>
            <p>Frances Hodgson Burnett</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre2.jpeg') }}" alt="Livre2">
            <h3>Voyage à travers les âges</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre3.jpeg') }}" alt="Livre3">
            <h3>À cœur ouvert</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre4.jpeg') }}" alt="Livre4">
            <h3>Les Aventuriers</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre4.jpeg') }}" alt="Livre4">
            <h3>Les Aventuriers</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre4.jpeg') }}" alt="Livre4">
            <h3>Les Aventuriers</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre4.jpeg') }}" alt="Livre4">
            <h3>Les Aventuriers</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre4.jpeg') }}" alt="Livre4">
            <h3>Les Aventuriers</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

        <div class="carte-livre">
            <img src="{{ asset('IMAGES/livre4.jpeg') }}" alt="Livre4">
            <h3>Les Aventuriers</h3>
            <p>Auteur inconnu</p>
            <a href="#" class="bouton-description">Voir description</a>
        </div>

    </div>-->

<style>

.grille-livres{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.carte-livre{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.carte-livre img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.carte-livre h3{
    padding:15px 15px 5px;
}

.carte-livre p{
    padding:0 15px 20px;
    color:#666;
}
.bouton-description{
    display: block;
    width: max-content;
    margin: 13px 50px 8px;
    padding: 9px 17px;
    background: #929ef7;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
}

.bouton-description:hover{
    background:#d94f9b;
}

.formulaire-recherche{
    max-width:650px;
    margin:0 auto 30px;
    display:flex;
    gap:10px;
}

.formulaire-recherche input{
    flex:1;
    padding:13px;
    border:1px solid #ddd;
    border-radius:10px;
}

.formulaire-recherche button{
    background:#e56cab;
    color:white;
    border:none;
    padding:13px 20px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

@media(max-width:700px){
    .formulaire-recherche{
        flex-direction:column;
    }
}
</style>

@endsection