@extends('layouts.app')

@section('contenu')

<section class="page-detail-livre">

    <a href="/livres" class="lien-retour-haut">
        ← Retour au catalogue
    </a>

    <article class="detail-livre">

        <div class="zone-couverture">

            <div class="fond-couverture">

                <img
                    src="{{ asset('images/' . $livre->image) }}"
                    alt="Couverture du livre {{ $livre->titre }}"
                    loading="lazy"
                >

            </div>

        </div>

        <div class="contenu-detail">

            <span class="etiquette-livre">
                Livre
            </span>

            <h1>{{ $livre->titre }}</h1>

            <p class="auteur-detail">
                Par {{ $livre->auteur }}
            </p>

            <div class="informations-livre">

                <div class="information">
                    <span class="icone-information">✍️</span>

                    <div>
                        <small>Auteur</small>
                        <strong>{{ $livre->auteur }}</strong>
                    </div>
                </div>

                <div class="information">
                    <span class="icone-information">📚</span>

                    <div>
                        <small>Disponibilité</small>

                        <strong
                            class="statut-detail
                            {{ $livre->disponibilite === 'Disponible'
                                ? 'statut-disponible'
                                : 'statut-indisponible' }}"
                        >
                            {{ $livre->disponibilite }}
                        </strong>
                    </div>
                </div>

            </div>

            <div class="bloc-description">

                <h2>Description</h2>

                <p>
                    {{ $livre->description }}
                </p>

            </div>

            <div class="actions-detail">

                <a href="/livres" class="bouton-retour">
                    <span>←</span>
                    Retour aux livres
                </a>

            </div>

        </div>

    </article>

</section>

<style>
    .page-detail-livre,
    .page-detail-livre * {
        box-sizing: border-box;
    }

    .page-detail-livre {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: clamp(14px, 4vw, 42px) 0;
    }

    .lien-retour-haut {
        display: inline-flex;
        align-items: center;
        margin-bottom: 18px;
        color: #263b72;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition:
            color .2s ease,
            transform .2s ease;
    }

    .lien-retour-haut:hover {
        color: #e56cab;
        transform: translateX(-3px);
    }

    .detail-livre {
        width: 100%;
        min-width: 0;
        display: grid;
        grid-template-columns: minmax(280px, 390px) minmax(0, 1fr);
        gap: clamp(28px, 5vw, 58px);
        align-items: stretch;
        padding: clamp(22px, 4vw, 42px);
        background: rgba(255, 255, 255, .94);
        border: 1px solid rgba(229, 108, 171, .14);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 18px 50px rgba(38, 59, 114, .12),
            0 3px 10px rgba(0, 0, 0, .04);
    }

    /* Couverture */

    .zone-couverture {
        min-width: 0;
        display: flex;
        align-items: stretch;
    }

    .fond-couverture {
        position: relative;
        width: 100%;
        min-height: 500px;
        padding: clamp(20px, 4vw, 32px);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 20px;
        background:
            radial-gradient(
                circle at top right,
                rgba(255, 255, 255, .65),
                transparent 36%
            ),
            linear-gradient(
                135deg,
                #b9d6ff 0%,
                #e6dcff 46%,
                #f8c5dc 100%
            );
    }

    .fond-couverture::before,
    .fond-couverture::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .26);
    }

    .fond-couverture::before {
        width: 180px;
        height: 180px;
        top: -65px;
        left: -55px;
    }

    .fond-couverture::after {
        width: 145px;
        height: 145px;
        right: -45px;
        bottom: -45px;
    }

    .fond-couverture img {
        position: relative;
        z-index: 2;
        display: block;
        width: min(82%, 290px);
        height: auto;
        max-height: 440px;
        object-fit: contain;
        object-position: center;
        border-radius: 12px;
        filter: drop-shadow(0 20px 22px rgba(0, 0, 0, .23));
        transition:
            transform .45s ease,
            filter .45s ease;
    }

    .fond-couverture:hover img {
        transform: scale(1.035) rotate(-1deg);
        filter: drop-shadow(0 25px 28px rgba(0, 0, 0, .28));
    }

    /* Contenu */

    .contenu-detail {
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .etiquette-livre {
        display: inline-flex;
        width: max-content;
        max-width: 100%;
        margin-bottom: 13px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #fde8f3;
        color: #d94f9b;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .contenu-detail h1 {
        margin: 0;
        color: #263b72;
        font-size: clamp(30px, 4.5vw, 50px);
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .auteur-detail {
        margin: 12px 0 0;
        color: #797b89;
        font-size: 16px;
        font-style: italic;
        overflow-wrap: anywhere;
    }

    /* Informations */

    .informations-livre {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin: 28px 0;
    }

    .information {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        border: 1px solid rgba(146, 158, 247, .15);
        border-radius: 14px;
        background: linear-gradient(135deg, #fff8fc, #f6f7ff);
    }

    .icone-information {
        flex: 0 0 auto;
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: white;
        font-size: 20px;
        box-shadow: 0 5px 13px rgba(38, 59, 114, .09);
    }

    .information div {
        min-width: 0;
    }

    .information small {
        display: block;
        margin-bottom: 3px;
        color: #858794;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .information strong {
        display: block;
        color: #343747;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .statut-detail {
        width: max-content;
        max-width: 100%;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px !important;
    }

    .statut-disponible {
        color: #167746 !important;
        background: #e0f8ea;
    }

    .statut-indisponible {
        color: #b42318 !important;
        background: #fee7e5;
    }

    /* Description */

    .bloc-description {
        padding: clamp(18px, 3vw, 26px);
        border-left: 4px solid #e56cab;
        border-radius: 0 16px 16px 0;
        background: #fff8fc;
    }

    .bloc-description h2 {
        margin: 0 0 12px;
        color: #263b72;
        font-size: clamp(22px, 3vw, 29px);
    }

    .bloc-description p {
        margin: 0;
        color: #4d4f5e;
        font-size: 16px;
        line-height: 1.85;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* Bouton */

    .actions-detail {
        margin-top: 28px;
    }

    .bouton-retour {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: max-content;
        max-width: 100%;
        padding: 11px 17px;
        border-radius: 10px;
        background: linear-gradient(135deg, #929ef7, #e56cab);
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(146, 158, 247, .26);
        transition:
            transform .25s ease,
            box-shadow .25s ease;
    }

    .bouton-retour span {
        transition: transform .25s ease;
    }

    .bouton-retour:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(229, 108, 171, .3);
    }

    .bouton-retour:hover span {
        transform: translateX(-4px);
    }

    /* Tablette */

    @media (max-width: 900px) {
        .detail-livre {
            grid-template-columns: minmax(240px, 320px) minmax(0, 1fr);
            gap: 28px;
            padding: 26px;
        }

        .fond-couverture {
            min-height: 430px;
        }

        .informations-livre {
            grid-template-columns: 1fr;
        }
    }

    /* Téléphone */

    @media (max-width: 700px) {
        .page-detail-livre {
            padding: 10px 0 28px;
        }

        .detail-livre {
            grid-template-columns: 1fr;
            gap: 25px;
            padding: 18px;
            border-radius: 18px;
        }

        .zone-couverture {
            width: 100%;
        }

        .fond-couverture {
            width: 100%;
            min-height: 390px;
            padding: 24px 16px;
            border-radius: 15px;
        }

        .fond-couverture img {
            width: min(74%, 250px);
            max-height: 340px;
        }

        .contenu-detail h1 {
            font-size: 30px;
        }

        .auteur-detail {
            font-size: 15px;
        }

        .informations-livre {
            margin: 22px 0;
        }

        .bloc-description {
            padding: 18px;
        }

        .bloc-description p {
            font-size: 15px;
            line-height: 1.75;
        }

        .bouton-retour {
            width: 100%;
        }
    }

    /* Très petit écran */

    @media (max-width: 380px) {
        .detail-livre {
            padding: 14px;
        }

        .fond-couverture {
            min-height: 330px;
        }

        .fond-couverture img {
            width: 78%;
            max-height: 285px;
        }

        .contenu-detail h1 {
            font-size: 26px;
        }

        .information {
            padding: 13px;
        }

        .bloc-description {
            padding: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fond-couverture img,
        .lien-retour-haut,
        .bouton-retour,
        .bouton-retour span {
            transition: none;
        }

        .fond-couverture:hover img,
        .lien-retour-haut:hover,
        .bouton-retour:hover {
            transform: none;
        }
    }
</style>

@endsection