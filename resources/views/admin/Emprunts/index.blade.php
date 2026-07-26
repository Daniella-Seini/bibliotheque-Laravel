@extends('admin.layouts.app')

@section('contenu')

<div class="page-emprunts">

    <div class="entete-emprunts">

        <h1>📖 Gestion des emprunts</h1>

        <p>Enregistrer les livres empruntés et suivre les retours.</p>

    </div>

    @if(session('success'))

        <div class="message-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="bloc-formulaire">

        <h2>Nouvel emprunt</h2>

        <form method="POST" action="{{ route('admin.emprunts.store') }}" class="form-emprunt">

            @csrf

            <div class="champ">

                <label>Livre emprunté</label>

                <select name="livre_id" required>

                    <option value="">Choisir un livre</option>

                    @foreach($livres as $livre)

                        <option value="{{ $livre->id }}">{{ $livre->titre }}</option>

                    @endforeach

                </select>

            </div>

            <div class="champ">

                <label>Nom de la personne</label>

                <input type="text" name="nom_personne" placeholder="Ex : Amina Kouam" required>

            </div>

            <div class="champ">

                <label>Date d’emprunt</label>

                <input type="date" name="date_emprunt" required>

            </div>

            <div class="champ">

                <label>Date de retour prévue</label>

                <input type="date" name="date_retour" required>

            </div>

            <button type="submit" class="btn-enregistrer">

                Enregistrer l’emprunt

            </button>

        </form>

    </div>

    <div class="bloc-liste">

        <h2>Liste des livres empruntés</h2>

        <div class="grille-emprunts">

            @forelse($emprunts as $emprunt)

                <div class="carte-emprunt">

                    <div class="haut-carte">

                        <h3>{{ $emprunt->livre->titre }}</h3>

                        @if($emprunt->retourne)

                            <span class="badge rendu">Rendu</span>

                        @else

                            <span class="badge non-rendu">Non rendu</span>

                        @endif

                    </div>

                    <p><strong>Emprunteur :</strong> {{ $emprunt->nom_personne }}</p>

                    <p><strong>Date d’emprunt :</strong> {{ $emprunt->date_emprunt }}</p>

                    <p><strong>Date retour :</strong> {{ $emprunt->date_retour }}</p>

                    @if(!$emprunt->retourne)

                        <form action="{{ route('admin.emprunts.retour', $emprunt->id) }}" method="POST">

                            @csrf

                            <button type="submit" class="btn-retour">

                                ✅ Livre retourné

                            </button>

                        </form>

                    @endif

                </div>

            @empty

                <div class="aucun-emprunt">

                    Aucun emprunt enregistré pour le moment.

                </div>

            @endforelse

        </div>

    </div>

</div>

<style>

.page-emprunts{

    max-width:1100px;

    margin:auto;

    padding:25px;

}

.entete-emprunts{

    text-align:center;

    margin-bottom:25px;

}

.entete-emprunts h1{

    color:#263b72;

    font-size:32px;

}

.entete-emprunts p{

    color:#666;

}

.message-success{

    background:#d1fae5;

    color:#065f46;

    padding:14px;

    border-radius:10px;

    margin-bottom:20px;

    font-weight:bold;

    text-align:center;

}

.bloc-formulaire,

.bloc-liste{

    background:white;

    padding:25px;

    border-radius:18px;

    box-shadow:0 6px 18px rgba(0,0,0,.08);

    margin-bottom:30px;

}

.bloc-formulaire h2,

.bloc-liste h2{

    color:#263b72;

    margin-bottom:20px;

}

.form-emprunt{

    display:grid;

    grid-template-columns:repeat(2, 1fr);

    gap:18px;

}

.champ{

    display:flex;

    flex-direction:column;

}

.champ label{

    font-weight:bold;

    margin-bottom:7px;

    color:#333;

}

.champ input,

.champ select{

    padding:12px;

    border:1px solid #ddd;

    border-radius:10px;

    font-size:15px;

}

.btn-enregistrer{

    grid-column:1 / -1;

    background:#e56cab;

    color:white;

    border:none;

    padding:14px;

    border-radius:10px;

    font-weight:bold;

    cursor:pointer;

}

.grille-emprunts{

    display:grid;

    grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));

    gap:18px;

}

.carte-emprunt{

    background:#f9f9ff;

    padding:18px;

    border-radius:15px;

    box-shadow:0 4px 12px rgba(0,0,0,.07);

}

.haut-carte{

    display:flex;

    justify-content:space-between;

    gap:10px;

    align-items:flex-start;

}

.carte-emprunt h3{

    color:#263b72;

    font-size:18px;

    margin-bottom:12px;

}

.carte-emprunt p{

    color:#555;

    margin:7px 0;

    font-size:14px;

}

.badge{

    padding:6px 10px;

    border-radius:20px;

    font-size:12px;

    font-weight:bold;

    white-space:nowrap;

}

.rendu{

    background:#d1fae5;

    color:#065f46;

}

.non-rendu{

    background:#fee2e2;

    color:#991b1b;

}

.btn-retour{

    margin-top:12px;

    background:#27ae60;

    color:white;

    border:none;

    padding:10px 12px;

    border-radius:8px;

    cursor:pointer;

    font-weight:bold;

}

.aucun-emprunt{

    background:#f3f4f6;

    padding:20px;

    border-radius:10px;

    text-align:center;

    color:#666;

}

@media(max-width:700px){

    .page-emprunts{

        padding:15px;

    }

    .form-emprunt{

        grid-template-columns:1fr;

    }

    .entete-emprunts h1{

        font-size:25px;

    }

    .bloc-formulaire,

    .bloc-liste{

        padding:18px;

    }

}

</style>

@endsection