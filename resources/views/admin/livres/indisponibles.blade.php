@extends('admin.layouts.app')

@section('contenu')

<section class="page-indisponibles">

    <div class="entete-indisponibles">
        <div>
            <span>Suivi des emprunts</span>

            <h1>Livres indisponibles</h1>

            <p>
                Liste des livres actuellement empruntés avec le nom de leur emprunteur.
            </p>
        </div>

        <a href="/admin">
            ← Retour au tableau de bord
        </a>
    </div>

    @if($emprunts->isEmpty())

        <div class="aucun-emprunt">
            <img
                src="{{ asset('images/img2.jpeg') }}"
                alt="Logo Bibliothèque Roulante"
            >

            <h2>Aucun livre indisponible</h2>

            <p>
                Tous les livres sont actuellement disponibles.
            </p>
        </div>

    @else

        <div class="liste-indisponibles">

            @foreach($emprunts as $emprunt)

                <article class="ligne-indisponible">

                    <div class="miniature-indisponible">

                        @if($emprunt->livre)
                            <img
                                src="{{ asset('images/' . $emprunt->livre->image) }}"
                                alt="{{ $emprunt->livre->titre }}"
                                loading="lazy"
                            >
                        @else
                            <img
                                src="{{ asset('images/img2.jpeg') }}"
                                alt="Livre supprimé"
                            >
                        @endif

                    </div>

                    <div class="informations-indisponible">

                        <span class="badge-indisponible">
                            Indisponible
                        </span>

                        <h2>
                            {{ $emprunt->livre?->titre ?? 'Livre supprimé' }}
                        </h2>

                        <p>
                            Emprunté par :
                            <strong>{{ $emprunt->nom_personne }}</strong>
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    @endif

</section>

<style>
.page-indisponibles,
.page-indisponibles *{
    box-sizing:border-box;
}

.page-indisponibles{
    width:100%;
    max-width:1050px;
    margin:0 auto;
}

.entete-indisponibles{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:22px;
    margin-bottom:28px;
}

.entete-indisponibles span{
    display:inline-flex;
    margin-bottom:8px;
    padding:6px 12px;
    border-radius:999px;
    background:#fee7e5;
    color:#b42318;
    font-size:12px;
    font-weight:800;
    text-transform:uppercase;
}

.entete-indisponibles h1{
    margin:0;
    color:#263b72;
    font-size:clamp(28px,4vw,42px);
}

.entete-indisponibles p{
    margin:9px 0 0;
    color:#686b78;
    line-height:1.6;
}

.entete-indisponibles > a{
    flex:0 0 auto;
    padding:11px 15px;
    border-radius:10px;
    background:#263b72;
    color:white;
    text-decoration:none;
    font-size:14px;
    font-weight:700;
}

.liste-indisponibles{
    display:grid;
    gap:15px;
}

.ligne-indisponible{
    min-width:0;
    display:grid;
    grid-template-columns:92px minmax(0,1fr);
    align-items:center;
    gap:18px;
    padding:15px;
    border:1px solid rgba(229,108,171,.14);
    border-radius:17px;
    background:white;
    box-shadow:0 8px 22px rgba(38,59,114,.08);
    transition:
        transform .25s ease,
        box-shadow .25s ease;
}

.ligne-indisponible:hover{
    transform:translateY(-3px);
    box-shadow:0 13px 28px rgba(38,59,114,.13);
}

.miniature-indisponible{
    width:92px;
    height:116px;
    padding:8px;
    overflow:hidden;
    border-radius:12px;
    background:linear-gradient(135deg,#b9d6ff,#f8c5dc);
}

.miniature-indisponible img{
    display:block;
    width:100%;
    height:100%;
    object-fit:contain;
    border-radius:7px;
}

.informations-indisponible{
    min-width:0;
}

.badge-indisponible{
    display:inline-flex;
    margin-bottom:8px;
    padding:5px 9px;
    border-radius:999px;
    background:#fee7e5;
    color:#b42318;
    font-size:11px;
    font-weight:800;
}

.informations-indisponible h2{
    margin:0;
    color:#263b72;
    font-size:20px;
    overflow-wrap:anywhere;
}

.informations-indisponible p{
    margin:9px 0 0;
    color:#666977;
    font-size:15px;
    overflow-wrap:anywhere;
}

.informations-indisponible strong{
    color:#343747;
}

.aucun-emprunt{
    padding:45px 20px;
    border-radius:18px;
    background:white;
    text-align:center;
    box-shadow:0 10px 28px rgba(38,59,114,.09);
}

.aucun-emprunt img{
    width:62px;
    height:62px;
    margin:0 auto 15px;
    object-fit:cover;
    border-radius:15px;
}

.aucun-emprunt h2{
    color:#263b72;
}

.aucun-emprunt p{
    color:#747784;
}

@media(max-width:650px){
    .entete-indisponibles{
        align-items:flex-start;
        flex-direction:column;
    }

    .entete-indisponibles > a{
        width:100%;
        text-align:center;
    }

    .ligne-indisponible{
        grid-template-columns:74px minmax(0,1fr);
        gap:13px;
        padding:12px;
    }

    .miniature-indisponible{
        width:74px;
        height:98px;
    }

    .informations-indisponible h2{
        font-size:17px;
    }

    .informations-indisponible p{
        font-size:14px;
    }
}

@media(max-width:380px){
    .ligne-indisponible{
        grid-template-columns:1fr;
    }

    .miniature-indisponible{
        width:100%;
        height:190px;
    }
}
</style>

@endsection