@extends('layouts.app')

@section('contenu')

<h1 class="titre-page">📅 Planning de la bibliothèque</h1>

<section class="bloc-planning">

    @foreach($horaires as $horaire)

        <div class="carte-planning">
            <h2>{{ $horaire->jour }}</h2>

            @if($horaire->statut == 'ouvert')
                <p class="badge ouvert">Ouvert</p>
                <p class="heure">🕘 {{ $horaire->heure_ouverture }} - {{ $horaire->heure_fermeture }}</p>
            @else
                <p class="badge ferme">Fermé</p>
                <p class="heure">Aucun horaire disponible</p>
            @endif
        </div>

    @endforeach

</section>

<style>
.titre-page{
    text-align:center;
    margin-bottom:30px;
    color:#263b72;
}

.bloc-planning{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:25px;
}

.carte-planning{
    background:white;
    padding:25px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.carte-planning h2{
    color:#263b72;
    margin-bottom:15px;
}

.badge{
    display:inline-block;
    padding:8px 18px;
    border-radius:20px;
    font-weight:bold;
    margin-bottom:15px;
}

.ouvert{
    background:#dff7e8;
    color:#168a45;
}

.ferme{
    background:#fde2e2;
    color:#c0392b;
}

.heure{
    color:#555;
    font-weight:600;
}
</style>

@endsection