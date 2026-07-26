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

            <div class="zone-image-livre">
               <span class="badge-livre {{ $livre->disponibilite === 'Disponible' ? 'badge-disponible' : 'badge-indisponible' }}">
                    {{ $livre->disponibilite }}
                </span>

                <img
                    src="{{ asset('images/' . $livre->image) }}"
                    alt="{{ $livre->titre }}"
                    loading="lazy"
                >
            </div>

            <div class="contenu-carte-livre">

                <h3>{{ $livre->titre }}</h3>

                <p class="auteur-livre">
                    Par {{ $livre->auteur }}
                </p>

                <p class="extrait-description">
                    {{ \Illuminate\Support\Str::limit($livre->description, 115, '...') }}
                </p>

                <div class="bas-carte-livre">
                    <a
                        href="{{ route('livres.show', $livre->id) }}"
                        class="bouton-description"
                    >
                        Voir le livre
                        <span>→</span>
                    </a>
                </div>

            </div>

        </div>

    @endforeach
</div>


<style>

.grille-livres{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.liste-livres{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:24px;
    margin-top:28px;
}

.carte-livre{
    position:relative;
    min-width:0;
    display:flex;
    flex-direction:column;
    background:rgba(255,255,255,.95);
    border:1px solid rgba(229,108,171,.15);
    border-radius:20px;
    overflow:hidden;
    box-shadow:
        0 10px 30px rgba(38,59,114,.10),
        0 2px 8px rgba(0,0,0,.04);
    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}

.carte-livre::before{
    content:"";
    position:absolute;
    inset:0;
    border-radius:20px;
    pointer-events:none;
    background:linear-gradient(
        135deg,
        rgba(229,108,171,.08),
        transparent 42%,
        rgba(146,158,247,.07)
    );
    opacity:0;
    transition:opacity .35s ease;
}

.carte-livre:hover{
    transform:translateY(-8px);
    border-color:rgba(229,108,171,.35);
    box-shadow:
        0 18px 42px rgba(38,59,114,.18),
        0 5px 14px rgba(0,0,0,.06);
}

.carte-livre:hover::before{
    opacity:1;
}

.zone-image-livre{
    position:relative;
    width:100%;
    height:235px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:18px;
    overflow:hidden;
    background:linear-gradient(
        135deg,
        #b9d6ff 0%,
        #e9ddff 45%,
        #f8c5dc 100%
    );
}

.zone-image-livre::after{
    content:"";
    position:absolute;
    inset:auto -40px -55px auto;
    width:140px;
    height:140px;
    border-radius:50%;
    background:rgba(255,255,255,.28);
}

.zone-image-livre img{
    position:relative;
    z-index:2;
    display:block;
    width:78%;
    height:100%;
    object-fit:contain;
    object-position:center;
    border-radius:10px;
    filter:drop-shadow(0 12px 15px rgba(0,0,0,.18));
    transition:
        transform .45s ease,
        filter .45s ease;
}

.carte-livre:hover .zone-image-livre img{
    transform:scale(1.045) rotate(-1deg);
    filter:drop-shadow(0 16px 19px rgba(0,0,0,.24));
}

.badge-livre{
    position:absolute;
    top:14px;
    right:14px;
    z-index:3;
    padding:7px 11px;
    border-radius:999px;
    background:rgba(255,255,255,.92);
    color:#263b72;
    font-size:11px;
    font-weight:800;
    box-shadow:0 4px 12px rgba(0,0,0,.10);
}

.contenu-carte-livre{
    position:relative;
    z-index:2;
    display:flex;
    flex:1;
    flex-direction:column;
    padding:20px;
    text-align: center;
}

.categorie-livre{
    display:inline-flex;
    width:max-content;
    max-width:100%;
    margin-bottom:10px;
    padding:5px 10px;
    border-radius:999px;
    background:#fde8f3;
    color:#d94f9b;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.08em;
}

.carte-livre h3{
    margin:0;
    color:#263b72;
    font-size:19px;
    line-height:1.25;
    overflow-wrap:anywhere;
}

.auteur-livre{
    margin-top:8px;
    color:#7a7d8c;
    font-size:13px;
    font-style:italic;
    font-weight: 700;
}

.badge-disponible{
    color:#167746;
    background:#e0f8ea;
}

.badge-indisponible{
    color:#b42318;
    background:#fee7e5;
}

.extrait-description{
    margin-top:14px;
    color:#555866;
    font-size:14px;
    line-height:1.6;

    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.bas-carte-livre{
    margin-top:auto;
    padding-top:18px;
}

.bouton-description{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    width:max-content;
    max-width:100%;
    padding:9px 14px;
    border-radius:9px;
    background:linear-gradient(135deg,#929ef7,#e56cab);
    color:white;
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    box-shadow:0 6px 14px rgba(146,158,247,.25);
    transition:
        transform .25s ease,
        box-shadow .25s ease,
        filter .25s ease;
}

.bouton-description span{
    transition:transform .25s ease;
}

.bouton-description:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(229,108,171,.28);
    filter:saturate(1.08);
}

.bouton-description:hover span{
    transform:translateX(4px);
}

@media(max-width:1100px){
    .liste-livres{
        grid-template-columns:repeat(3,minmax(0,1fr));
    }
}

@media(max-width:850px){
    .liste-livres{
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
    }

    .zone-image-livre{
        height:225px;
    }
}

@media(max-width:560px){
    .liste-livres{
        grid-template-columns:1fr;
        gap:18px;
    }

    .carte-livre{
        max-width:420px;
        width:100%;
        margin:0 auto;
    }

    .zone-image-livre{
        height:260px;
    }

    .contenu-carte-livre{
        padding:18px;
    }

    .carte-livre h3{
        font-size:18px;
    }
}

@media(prefers-reduced-motion:reduce){
    .carte-livre,
    .carte-livre::before,
    .zone-image-livre img,
    .bouton-description,
    .bouton-description span{
        transition:none;
    }

    .carte-livre:hover,
    .bouton-description:hover{
        transform:none;
    }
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