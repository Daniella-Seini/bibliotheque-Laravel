@extends('admin.layouts.app')

@section('contenu')

<h1 class="titre-page">📚 Gestion des livres</h1>

@if (session('success'))
    <div class = "message-success">
        {{session ('success')}}
    </div>
@endif

<div class="zone-actions">
    <a class="bouton-ajouter" href="{{ route('admin.livres.create') }}">
        ➕ Ajouter un livre
    </a>
</div>

<div class="grille-admin" >

@foreach($livres as $livre)

    <div class="carte-admin">

        @if($livre->image)
            <img src="{{ asset('images/' . $livre->image) }}" alt="{{ $livre->titre }}">
        @else
            <div class="image-vide">Aucune image</div>
        @endif

        <div class="contenu-carte">
            <h3>{{ $livre->titre }}</h3>
            <p>{{ $livre->auteur }}</p>
            <span>{{ $livre->disponibilite }}</span>

            <div class="boutons-admin">

                <a class="bouton-modifier" href="{{ route('admin.livres.edit', $livre->id) }}">
                    Modifier
                </a>

                <form action="{{ route('admin.livres.destroy', $livre->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="bouton-supprimer" type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce livre ?')">
                        Supprimer
                    </button>
                </form>

            </div>
        </div>

    </div>

@endforeach


</div>


<style>
.titre-page{
    text-align:center;
    margin-bottom:25px;
    color:#263b72;
}

.zone-actions{
    text-align:right;
    margin-bottom:25px;
}

.bouton-ajouter{
    display:inline-block;
    background:#e56cab;
    color:white;
    padding:13px 22px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
}

.message-success{
    background: #d1e7dd;
    color: #0f5132;
    padding: 14px 18px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    margin-bottom: 20px;
}
.grille-admin{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:25px;
}

.carte-admin{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.carte-admin img,
.image-vide{
    width:100%;
    height:150px;
}

.image-vide{
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f3e6f1;
    color:#777;
}

.contenu-carte{
    padding:18px;
}

.contenu-carte h3{
    color:#263b72;
    margin-bottom:8px;
    text-align: center;
    
}

.contenu-carte p{
    color:#666;
    margin-bottom:10px;
    text-align: center;
}

.contenu-carte span{
    background: #fdebf6;
    color: #8b3d67;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    margin-bottom: 15px;
    justify-content: center;
    display: flex;
}

.boutons-admin{
    display: flex;
    gap: 10px;
    margin-top: 12px;
    justify-content: center;
}

.boutons-admin form{
    margin:0;
}

.bouton-modifier,
.bouton-supprimer{
    border:none;
    padding:10px 14px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    font-size:14px;
}

.bouton-modifier{
    background:#263b72;
    color:white;
}

.bouton-supprimer{
    background:#e74c3c;
    color:white;
}

@media(max-width:700px){
    .zone-actions{
        text-align:center;
    }

    .boutons-admin{
        flex-direction:column;
    }

    .bouton-modifier,
    .bouton-supprimer{
        width:100%;
        text-align:center;
    }
}
</style>

@endsection