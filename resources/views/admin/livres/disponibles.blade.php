@extends('admin.layouts.app')

@section('contenu')

<section class="page-liste-livres">

    <div class="entete-page-liste">
        <div>
            <span class="etiquette-page">Catalogue administrateur</span>
            <h1>Livres disponibles</h1>
            <p>
                Liste de tous les livres actuellement disponibles à la bibliothèque.
            </p>
        </div>

        <a href="/admin" class="bouton-retour-dashboard">
            ← Retour au tableau de bord
        </a>
    </div>

    @if($livres->isEmpty())

        <div class="etat-vide">
            <img
                src="{{ asset('images/img2.jpeg') }}"
                alt="Logo Bibliothèque Roulante"
            >

            <h2>Aucun livre disponible</h2>

            <p>
                Tous les livres sont actuellement empruntés.
            </p>
        </div>

    @else

        <div class="grille-livres-admin">

            @foreach($livres as $livre)

                <article class="carte-livre-disponible">

                    <div class="image-livre-admin">
                        <img
                            src="{{ asset('images/' . $livre->image) }}"
                            alt="{{ $livre->titre }}"
                            loading="lazy"
                        >

                        <span class="badge-disponible">
                            Disponible
                        </span>
                    </div>

                    <div class="contenu-livre-admin">

                        <h2>{{ $livre->titre }}</h2>

                        <p class="auteur-livre-admin">
                            Par {{ $livre->auteur }}
                        </p>

                        @if($livre->description)
                            <p class="description-courte-admin">
                                {{ \Illuminate\Support\Str::limit($livre->description, 120, '...') }}
                            </p>
                        @endif

                        <a
                            href="{{ route('livres.show', $livre->id) }}"
                            class="bouton-voir-livre"
                        >
                            Voir la description
                            <span>→</span>
                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    @endif

</section>

<style>
.page-liste-livres,
.page-liste-livres *{
    box-sizing:border-box;
}

.page-liste-livres{
    width:100%;
    max-width:1250px;
    margin:0 auto;
}

.entete-page-liste{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:24px;
    margin-bottom:30px;
}

.etiquette-page{
    display:inline-flex;
    margin-bottom:8px;
    padding:6px 12px;
    border-radius:999px;
    background:#fde8f3;
    color:#d94f9b;
    font-size:12px;
    font-weight:800;
    text-transform:uppercase;
}

.entete-page-liste h1{
    margin:0;
    color:#263b72;
    font-size:clamp(28px,4vw,42px);
}

.entete-page-liste p{
    margin:9px 0 0;
    color:#686b78;
    line-height:1.6;
}

.bouton-retour-dashboard{
    flex:0 0 auto;
    padding:11px 15px;
    border-radius:10px;
    background:#263b72;
    color:white;
    text-decoration:none;
    font-size:14px;
    font-weight:700;
}

.grille-livres-admin{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:22px;
}

.carte-livre-disponible{
    min-width:0;
    display:flex;
    flex-direction:column;
    overflow:hidden;
    border:1px solid rgba(229,108,171,.15);
    border-radius:19px;
    background:white;
    box-shadow:0 10px 28px rgba(38,59,114,.10);
    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.carte-livre-disponible:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 38px rgba(38,59,114,.16);
}

.image-livre-admin{
    position:relative;
    height:245px;
    padding:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#b9d6ff,#e8ddff,#f8c5dc);
}

.image-livre-admin img{
    display:block;
    width:78%;
    height:100%;
    object-fit:contain;
    border-radius:9px;
    filter:drop-shadow(0 13px 16px rgba(0,0,0,.20));
}

.badge-disponible{
    position:absolute;
    top:13px;
    right:13px;
    padding:6px 10px;
    border-radius:999px;
    background:#e0f8ea;
    color:#167746;
    font-size:11px;
    font-weight:800;
}

.contenu-livre-admin{
    flex:1;
    display:flex;
    flex-direction:column;
    padding:19px;
}

.contenu-livre-admin h2{
    margin:0;
    color:#263b72;
    font-size:19px;
    line-height:1.3;
    overflow-wrap:anywhere;
}

.auteur-livre-admin{
    margin:7px 0 0;
    color:#777b88;
    font-size:13px;
    font-style:italic;
}

.description-courte-admin{
    margin:13px 0 0;
    color:#555866;
    font-size:14px;
    line-height:1.6;

    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.bouton-voir-livre{
    width:max-content;
    max-width:100%;
    margin-top:auto;
    padding-top:18px;
    color:#d94f9b;
    text-decoration:none;
    font-size:13px;
    font-weight:800;
}

.etat-vide{
    padding:45px 20px;
    background:white;
    border-radius:18px;
    text-align:center;
    box-shadow:0 10px 28px rgba(38,59,114,.09);
}

.etat-vide img{
    width:62px;
    height:62px;
    margin:0 auto 15px;
    object-fit:cover;
    border-radius:15px;
}

.etat-vide h2{
    color:#263b72;
}

.etat-vide p{
    color:#747784;
}

@media(max-width:1000px){
    .grille-livres-admin{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:650px){
    .entete-page-liste{
        align-items:flex-start;
        flex-direction:column;
    }

    .bouton-retour-dashboard{
        width:100%;
        text-align:center;
    }

    .grille-livres-admin{
        grid-template-columns:1fr;
    }

    .carte-livre-disponible{
        width:100%;
        max-width:430px;
        margin:0 auto;
    }

    .image-livre-admin{
        height:270px;
    }
}

@media(max-width:380px){
    .image-livre-admin{
        height:235px;
    }

    .contenu-livre-admin{
        padding:16px;
    }
}
</style>

@endsection