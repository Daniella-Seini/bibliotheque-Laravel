
@extends('layouts.app')

@section('contenu')

<h1 class="titre-page"><i class="bi bi-geo-alt feature-icon"></i> Géolocalisation</h1>

<section class="bloc-carte">

    <div class="infos-carte">
        <h2>Localisation de la bibliothèque</h2>

        <p>
            La bibliothèque est située à Tradex Borne 10, Village.
            Elle est fixe et accueille les lecteurs directement sur place.
        </p>

        <ul>
            <li>Ville : Douala</li>
            <li>Lieu : Tradex Borne 10</li>
            <li>Quartier : Songa-Boko</li>
            <li>Repère : Maison blanche Petit-Robert </li>
        </ul>
    </div>

    <div class="carte-zone">
        <iframe 
            src="https://www.google.com/maps?q=Tradex%20Borne%2010%20Village%20Douala%20Cameroon&output=embed"
            loading="lazy">
        </iframe>
    </div>

</section>
<style>
.titre-page{
    text-align:center;
    margin-bottom:30px;
}

.bloc-carte{
    display:grid;
    grid-template-columns:1fr 1.5fr;
    gap:30px;
    align-items:center;
}

.infos-carte{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.infos-carte h2{
    color:#263b72;
    margin-bottom:15px;
}

.infos-carte p{
    line-height:1.7;
    margin-bottom:20px;
}

.infos-carte li{
    margin-bottom:10px;
}

.carte-zone{
    background:white;
    padding:12px;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.carte-zone iframe{
    width:100%;
    height:420px;
    border:0;
    border-radius:14px;
}

@media(max-width:900px){
    .bloc-carte{
        grid-template-columns:1fr;
    }
}
</style>

@endsection