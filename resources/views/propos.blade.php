@extends('layouts.app')

@section('contenu')

<section class="page-propos">

    <div class="bloc-presentation">

        <h1>À propos de la Bibliothèque Roulante</h1>

        <div class="texte-presentation">

            <p>

                La Bibliothèque Roulante de Lorena Nolwen est un espace de lecture

                aménagé au lieu-dit Maison Blanche Petit-Robert, quartier

                Songa-Boko à Douala, au Cameroun.

            </p>

            <p>

                La Bibliothèque Roulante a pour mission d’initier à la lecture,

                aux arts et à la culture les jeunes vivant dans la périphérie

                et éloignés géographiquement des grands espaces culturels.

            </p>

            <p>

                Le fonds documentaire de la bibliothèque provient en grande

                partie des livres personnels de Miss Littérature Afrique 2025,

                ainsi que des ouvrages collectés auprès de ses proches et partenaires.

            </p>
            <p>
                La Bibliothèque Roulante de Lorena Nolwen est plus qu’un lieu où

                emprunter des livres. Elle se veut un espace de formation,

                d’éveil et de rencontres. Elle souhaite promouvoir la littérature,

                la culture et le savoir dans les quartiers populaires et les

                milieux défavorisés . <br> Elle reste ouverte à toute collaboration ou soutien afin de renforcer ces actions et de pérenniser son impact sur les jeunes générations.
            </p>

            <h2>Catégories disponibles</h2>

            <ul class="liste-categories">

                <li>

                    <strong>Littérature générale :</strong>

                    romans classiques et contemporains, poésie et théâtre.

                </li>

                <li>

                    <strong>Littératures africaine, américaine et européenne :</strong>

                    auteurs publiés en français.

                </li>

                <li>

                    <strong>Jeunesse :</strong>

                    contes, albums illustrés, bandes dessinées et romans jeunesse.

                </li>

                <li>

                    <strong>Sciences humaines et sociales :</strong>

                    histoire, économie, comptabilité et gestion.

                </li>

                <li>

                    <strong>Sciences et techniques :</strong>

                    ouvrages d’initiation aux technologies de l’information

                    et de la communication.

                </li>

            </ul>

            <div class="chiffres-cles">

                <div class="chiffre">

                    <span>📚</span>

                    <div>

                        <strong>+350</strong>

                        <p>documents physiques</p>

                    </div>

                </div>

                <div class="chiffre">

                    <span>💻</span>

                    <div>

                        <strong>Fonds numérique</strong>

                        <p>Pas encore comptabilisé</p>

                    </div>

                </div>

            </div>

            <p class="conclusion-propos">

             « Virginia Woolf disait que les livres tiennent debout tout seuls. À la bibliothèque roulante de Lorena Nolwen, les livres tiennent sur quatre roues.»

            </p>

        </div>

    </div>

    <div class="section-cliches">

        <div class="entete-cliches">

            <span>Galerie</span>

            <h2>Quelques clichés d'évènements💫</h2>

            <p>Découvrez quelques moments à la Bibliothèque Roulante.</p>

        </div>

        <div class="grille-cliche">

            <figure class="carte-cliche">

                <img

                    src="{{ asset('images/evt1.jpeg') }}"

                    alt="Activité de la Bibliothèque Roulante"

                    loading="lazy"

                >

                <figcaption>L'inauguration de la Bibliothèque Roulante le 04 Septembre 2025</figcaption>

            </figure>

            <figure class="carte-cliche">

                <img

                    src="{{ asset('images/evt2.jpeg') }}"

                    alt="Espace de lecture"

                    loading="lazy"

                >

                <figcaption>Le Réveillon du Livre le 30 Décembre 2025</figcaption>

            </figure>

            <figure class="carte-cliche">

                <img

                    src="{{ asset('images/evt3.jpeg') }}"

                    alt="Collection de livres"

                    loading="lazy"

                >

                <figcaption>L'atelier d'écriture de l'association LÉA BOOK à la Bibliothèque Roulante le 30 Juin 2026</figcaption>

            </figure>

            <figure class="carte-cliche">

                <img

                    src="{{ asset('images/v1.jpeg') }}"

                    alt="Animation culturelle"

                    loading="lazy"

                >

                <figcaption>Quelques usagers de la bibliotheque</figcaption>

            </figure>

            <figure class="carte-cliche">

                <img

                    src="{{ asset('images/V2.jpeg') }}"

                    alt="Moment de partage"

                    loading="lazy"

                >

                <figcaption> Quelques usagers de la bibliotheque</figcaption>

            </figure>

            <figure class="carte-cliche">

                <img

                    src="{{ asset('images/V3.jpeg') }}"

                    alt="Présentation de la bibliothèque"

                    loading="lazy"

                >

                <figcaption>Quelques usagers de la bibliotheque</figcaption>

            </figure>

        </div>

    </div>

</section>

<style>

    .page-propos,

    .page-propos * {

        box-sizing: border-box;

    }

    .page-propos {

        width: 100%;

        max-width: 1200px;

        margin: 0 auto;

        padding: clamp(16px, 4vw, 42px) 0;

    }

    /* Bloc principal */

    .bloc-presentation {

        width: 100%;

        padding: clamp(20px, 4vw, 42px);

        background: rgba(255, 255, 255, 0.82);

        border: 1px solid rgba(229, 108, 171, 0.14);

        border-radius: 22px;

        box-shadow: 0 12px 35px rgba(38, 59, 114, 0.08);

        overflow: hidden;

    }

    .bloc-presentation h1 {

        max-width: 780px;

        margin: 0 0 28px;

        color: #263b72;

        font-size: clamp(28px, 4vw, 44px);

        line-height: 1.18;

        overflow-wrap: anywhere;

    }

    .texte-presentation {

        width: 100%;

        min-width: 0;

    }

    .texte-presentation > p {

        margin: 0 0 18px;

        color: #3f4150;

        font-size: clamp(15px, 1.7vw, 18px);

        line-height: 1.8;

        overflow-wrap: anywhere;

    }

    .texte-presentation h2 {

        margin: 30px 0 16px;

        color: #263b72;

        font-size: clamp(21px, 3vw, 28px);

    }

    /* Liste */

    .liste-categories {

        display: grid;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 14px;

        margin: 0 0 28px;

        padding: 0;

        list-style: none;

    }

    .liste-categories li {

        position: relative;

        min-width: 0;

        padding: 17px 17px 17px 46px;

        background: linear-gradient(135deg, #fff7fb, #f5f6ff);

        border: 1px solid rgba(229, 108, 171, 0.15);

        border-radius: 14px;

        color: #4a4b58;

        font-size: 15px;

        line-height: 1.6;

        overflow-wrap: anywhere;

    }

    .liste-categories li::before {

        content: "✓";

        position: absolute;

        top: 17px;

        left: 17px;

        width: 21px;

        height: 21px;

        border-radius: 50%;

        background: #e56cab;

        color: white;

        display: grid;

        place-items: center;

        font-size: 12px;

        font-weight: 800;

    }

    /* Chiffres clés */

    .chiffres-cles {

        display: grid;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 18px;

        margin: 28px 0;

    }

    .chiffre {

        display: flex;

        align-items: center;

        gap: 16px;

        min-width: 0;

        padding: 20px;

        background: linear-gradient(135deg, #fdebf6, #eef1ff);

        border-radius: 16px;

    }

    .chiffre > span {

        flex: 0 0 auto;

        font-size: 34px;

    }

    .chiffre div {

        min-width: 0;

    }

    .chiffre strong {

        display: block;

        color: #263b72;

        font-size: clamp(19px, 2.5vw, 27px);

        overflow-wrap: anywhere;

    }

    .chiffre p {

        margin: 4px 0 0;

        color: #606273;

        font-size: 14px;

    }

    .conclusion-propos {

        margin-bottom: 0 !important;

        padding: 20px;

        border-left: 4px solid #e56cab;

        background: #fff8fc;

        border-radius: 0 14px 14px 0;

    }

    /* Galerie */

    .section-cliches {

        width: 100%;

        margin-top: clamp(30px, 5vw, 55px);

    }

    .entete-cliches {

        margin-bottom: 24px;

        text-align: center;

    }

    .entete-cliches > span {

        display: inline-block;

        margin-bottom: 8px;

        padding: 7px 14px;

        background: #fde4f1;

        color: #d94f9b;

        border-radius: 999px;

        font-size: 13px;

        font-weight: 700;

        text-transform: uppercase;

        letter-spacing: 0.08em;

    }

    .entete-cliches h2 {

        margin: 0;

        color: #263b72;

        font-size: clamp(25px, 4vw, 38px);

    }

    .entete-cliches p {

        max-width: 640px;

        margin: 10px auto 0;

        color: #636574;

        font-size: 16px;

        line-height: 1.6;

    }

    .grille-cliche {

        width: 100%;

        display: grid;

        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 24px;

    }

    .carte-cliche {

        position: relative;

        width: 100%;

        min-width: 0;

        aspect-ratio: 4 / 3;

        margin: 0;

        background: white;

        border-radius: 18px;

        overflow: hidden;

        box-shadow: 0 8px 22px rgba(38, 59, 114, 0.12);

        isolation: isolate;

        cursor: pointer;

        transition:

            transform 0.35s ease,

            box-shadow 0.35s ease;

    }

    .carte-cliche::after {

        content: "";

        position: absolute;

        inset: 0;

        z-index: 1;

        background: linear-gradient(

            to top,

            rgba(24, 27, 48, 0.72),

            transparent 55%

        );

        opacity: 0.72;

        transition: opacity 0.35s ease;

        pointer-events: none;

    }

    .carte-cliche img {

        display: block;

        width: 100%;

        height: 100%;

        max-width: 100%;

        object-fit: cover;

        object-position: center;

        transition:

            transform 0.65s ease,

            filter 0.35s ease;

    }

    .carte-cliche figcaption {

        position: absolute;

        right: 18px;

        bottom: 16px;

        left: 18px;

        z-index: 2;

        color: white;

        font-size: 16px;

        font-weight: 700;

        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);

        transform: translateY(5px);

        transition: transform 0.35s ease;

    }

    .carte-cliche:hover {

        transform: translateY(-8px);

        box-shadow: 0 18px 38px rgba(38, 59, 114, 0.2);

    }

    .carte-cliche:hover img {

        transform: scale(1.09);

        filter: saturate(1.08) contrast(1.04);

    }

    .carte-cliche:hover::after {

        opacity: 0.9;

    }

    .carte-cliche:hover figcaption {

        transform: translateY(0);

    }

    /* Tablette */

    @media (max-width: 900px) {

        .liste-categories,

        .chiffres-cles {

            grid-template-columns: 1fr;

        }

        .grille-cliche {

            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 18px;

        }

    }

    /* Téléphone */

    @media (max-width: 600px) {

        .page-propos {

            padding: 12px 0 26px;

        }

        .bloc-presentation {

            padding: 22px 17px;

            border-radius: 16px;

        }

        .bloc-presentation h1 {

            margin-bottom: 20px;

            font-size: 27px;

        }

        .texte-presentation > p {

            font-size: 15px;

            line-height: 1.7;

            text-align: left;

        }

        .liste-categories {

            gap: 10px;

        }

        .liste-categories li {

            padding: 15px 14px 15px 42px;

            font-size: 14px;

        }

        .liste-categories li::before {

            top: 15px;

            left: 14px;

        }

        .chiffre {

            padding: 16px;

        }

        .conclusion-propos {

            padding: 16px;

        }

        .grille-cliche {

            grid-template-columns: 1fr;

            gap: 16px;

        }

        .carte-cliche {

            aspect-ratio: 16 / 11;

            border-radius: 15px;

        }

        .carte-cliche figcaption {

            right: 15px;

            bottom: 14px;

            left: 15px;

            font-size: 15px;

        }

    }

    /* Petit téléphone */

    @media (max-width: 380px) {

        .bloc-presentation {

            padding: 18px 14px;

        }

        .bloc-presentation h1 {

            font-size: 24px;

        }

        .entete-cliches h2 {

            font-size: 24px;

        }

    }

    /* Accessibilité */

    @media (prefers-reduced-motion: reduce) {

        .carte-cliche,

        .carte-cliche img,

        .carte-cliche figcaption,

        .carte-cliche::after {

            transition: none;

        }

        .carte-cliche:hover {

            transform: none;

        }

        .carte-cliche:hover img {

            transform: none;

        }

    }

</style>

@endsection