@extends('layouts.app')

@section('contenu')

<section class="page-contact">

    <div class="entete-contact">
        <span class="etiquette-contact">Restons en contact</span>

        <h1>📞 Contact</h1>

        <p>
            Une question sur les livres, les horaires ou l’accès à la bibliothèque ?
            Retrouvez ici toutes les informations utiles pour nous joindre facilement.
        </p>
    </div>

    <div class="conteneur-contact">

        <article class="carte-contact">

            <div class="titre-carte-contact">
                <span class="icone-carte-contact">💬</span>

                <div>
                    <small>Bibliothèque Roulante</small>
                    <h2>Nous contacter</h2>
                </div>
            </div>

            <p class="introduction-contact">
                Pour toute information sur les livres, les horaires ou l’accès à la
                bibliothèque, vous pouvez nous écrire directement sur WhatsApp,
                nous retrouver sur Facebook ou nous envoyer un courriel.
            </p>

            <div class="grille-infos-contact">

                <div class="info-contact">
                    <span class="icone-info-contact">📍</span>

                    <div>
                        <small>Adresse</small>
                        <strong>Tradex Borne 10, Village, Douala</strong>
                    </div>
                </div>

                <div class="info-contact">
                    <span class="icone-info-contact icone-whatsapp">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                fill="currentColor"
                                d="M20.52 3.48A11.83 11.83 0 0 0 12.08 0C5.5 0 .15 5.35.15 11.93c0 2.1.55 4.15 1.6 5.96L.05 24l6.27-1.64a11.9 11.9 0 0 0 5.76 1.47h.01c6.58 0 11.93-5.35 11.93-11.93 0-3.19-1.24-6.19-3.5-8.42Z"
                            />
                        </svg>
                    </span>

                    <div>
                        <small>WhatsApp</small>
                        <strong>+237 6 81 02 88 52</strong>
                    </div>
                </div>

                <div class="info-contact">
                    <span class="icone-info-contact icone-facebook">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                fill="currentColor"
                                d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.03 1.79-4.7 4.53-4.7 1.31 0 2.68.24 2.68.24v2.96h-1.51c-1.49 0-1.96.93-1.96 1.89v2.27h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07Z"
                            />
                        </svg>
                    </span>

                    <div>
                        <small>Facebook</small>
                        <strong>Bibliothèque Roulante</strong>
                    </div>
                </div>

                <div class="info-contact">
                    <span class="icone-info-contact">✉️</span>

                    <div>
                        <small>Adresse e-mail</small>
                        <strong>
                            labiblioroulantedelorenanolwen@gmail.com
                        </strong>
                    </div>
                </div>

            </div>

            <div class="boutons-contact">

                        <a
                            class="bouton-contact bouton-whatsapp"
                            href="https://wa.me/237681028852"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <svg
                                class="icone-reseau"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    fill="currentColor"
                                    d="M20.52 3.48A11.83 11.83 0 0 0 12.08 0C5.5 0 .15 5.35.15 11.93c0 2.1.55 4.15 1.6 5.96L.05 24l6.27-1.64a11.9 11.9 0 0 0 5.76 1.47h.01c6.58 0 11.93-5.35 11.93-11.93 0-3.19-1.24-6.19-3.5-8.42ZM12.08 21.8h-.01a9.8 9.8 0 0 1-4.99-1.37l-.36-.21-3.72.97.99-3.63-.23-.37a9.76 9.76 0 0 1-1.5-5.26c0-5.42 4.41-9.83 9.84-9.83a9.76 9.76 0 0 1 6.95 2.88 9.77 9.77 0 0 1 2.88 6.95c0 5.42-4.41 9.83-9.85 9.83Zm5.39-7.36c-.29-.15-1.74-.86-2.01-.96-.27-.1-.47-.15-.67.15-.2.29-.77.96-.94 1.16-.17.2-.35.22-.64.07-.29-.15-1.24-.46-2.36-1.46-.87-.78-1.46-1.74-1.63-2.03-.17-.29-.02-.45.13-.6.13-.13.29-.35.44-.52.15-.17.2-.29.29-.49.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.29-1.04 1.01-1.04 2.47s1.06 2.87 1.21 3.07c.15.2 2.09 3.19 5.06 4.47.71.31 1.26.49 1.69.63.71.23 1.35.2 1.86.12.57-.09 1.74-.71 1.99-1.4.25-.69.25-1.28.17-1.4-.07-.12-.27-.2-.57-.35Z"
                                />
                            </svg>

                            Écrire sur WhatsApp
                        </a>

                        <a
                            class="bouton-contact bouton-facebook"
                            href="https://web.facebook.com/people/La-Biblioth%C3%A8que-Roulante-de-Lorena-Nolwen/61580354432915/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <svg
                                class="icone-reseau"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    fill="currentColor"
                                    d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.03 1.79-4.7 4.53-4.7 1.31 0 2.68.24 2.68.24v2.96h-1.51c-1.49 0-1.96.93-1.96 1.89v2.27h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07Z"
                                />
                            </svg>

                            Nous retrouver sur Facebook
                        </a>

                        <a
                            class="bouton-contact bouton-email"
                            href="mailto:labiblioroulantedelorenanolwen@gmail.com"
                        >
                            <svg
                                class="icone-reseau"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    fill="currentColor"
                                    d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"
                                />
                            </svg>

                            Envoyer un e-mail
                        </a>

                        </div>

        </article>

        <aside class="carte-disponibilite-contact">

            <div class="decor-contact">
                <span>📚</span>
            </div>

            <h2>Un espace de lecture proche de vous</h2>

            <p>
                La Bibliothèque Roulante accompagne les lecteurs, les familles
                et les jeunes dans l’accès aux livres, à la culture et à la formation.
            </p>

            <div class="petites-infos-contact">

                <div>
                    <span>🕒</span>
                    <p>
                        <strong>Horaires</strong>
                        Consultez notre planning avant votre visite.
                    </p>
                </div>

                <div>
                    <span>📍</span>
                    <p>
                        <strong>Localisation</strong>
                        Retrouvez-nous à Tradex Borne 10, Village, Douala.
                    </p>
                </div>

                <div>
                    <span>📖</span>
                    <p>
                        <strong>Catalogue</strong>
                        Découvrez les livres disponibles sur le site.
                    </p>
                </div>

            </div>

            <div class="liens-secondaires-contact">
                <a href="/planning">Voir le planning</a>
                <a href="/livres">Voir les livres</a>
                <a href="/carte">Voir la carte</a>
            </div>

        </aside>

    </div>

</section>

<style>
    .page-contact,
    .page-contact * {
        box-sizing: border-box;
    }

    .page-contact {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: clamp(16px, 4vw, 42px) 0;
    }

    /* En-tête */

    .entete-contact {
        max-width: 760px;
        margin: 0 auto 34px;
        text-align: center;
    }

    .etiquette-contact {
        display: inline-flex;
        margin-bottom: 12px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #fde8f3;
        color: #d94f9b;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .entete-contact h1 {
        margin: 0;
        color: #263b72;
        font-size: clamp(30px, 5vw, 48px);
        line-height: 1.15;
    }

    .entete-contact p {
        margin: 15px auto 0;
        color: #626574;
        font-size: clamp(15px, 1.8vw, 18px);
        line-height: 1.7;
    }

    /* Grille principale */

    .conteneur-contact {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(280px, .75fr);
        gap: 26px;
        align-items: stretch;
    }

    .carte-contact,
    .carte-disponibilite-contact {
        min-width: 0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow:
            0 14px 38px rgba(38, 59, 114, .11),
            0 3px 10px rgba(0, 0, 0, .04);
    }

    /* Carte principale */

    .carte-contact {
        padding: clamp(22px, 4vw, 38px);
        background: rgba(255, 255, 255, .95);
        border: 1px solid rgba(229, 108, 171, .15);
    }

    .titre-carte-contact {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }

    .icone-carte-contact {
        flex: 0 0 auto;
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 15px;
        background: linear-gradient(135deg, #fdebf6, #eef1ff);
        font-size: 25px;
        box-shadow: 0 8px 20px rgba(38, 59, 114, .09);
    }

    .titre-carte-contact small {
        display: block;
        margin-bottom: 3px;
        color: #d94f9b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .titre-carte-contact h2 {
        margin: 0;
        color: #263b72;
        font-size: clamp(24px, 3vw, 31px);
    }

    .introduction-contact {
        margin: 0 0 25px;
        color: #555866;
        font-size: 16px;
        line-height: 1.8;
    }

    /* Informations */

    .grille-infos-contact {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 26px;
    }

    .info-contact {
        min-width: 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border: 1px solid rgba(229, 108, 171, .13);
        border-radius: 15px;
        background: linear-gradient(135deg, #fff8fc, #f7f7ff);
        transition:
            transform .25s ease,
            box-shadow .25s ease;
    }

    .info-contact:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(38, 59, 114, .09);
    }

    .icone-info-contact {
        flex: 0 0 auto;
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #ffffff;
        font-size: 18px;
        box-shadow: 0 5px 13px rgba(38, 59, 114, .08);
    }

    .info-contact div {
        min-width: 0;
    }
    .icone-info-contact svg{
    width:19px;
    height:19px;
    }
    .icone-info-contact svg{
    width:19px;
    height:19px;
    }

    .icone-whatsapp{
        color:#25D366;
    }

    .icone-facebook{
        color:#1877F2;
    }
    .icone-whatsapp{
        color:#25D366;
    }

    .icone-facebook{
        color:#1877F2;
    }
    .info-contact small {
        display: block;
        margin-bottom: 4px;
        color: #898b98;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .info-contact strong {
        display: block;
        color: #373a4a;
        font-size: 14px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    /* Boutons */

        .boutons-contact{
            display:grid;
            grid-template-columns:repeat(3, minmax(0, 1fr));
            gap:12px;
        }

        .bouton-contact{
            min-width:0;
            min-height:50px;
            padding:12px 14px;

            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;

            border-radius:11px;
            color:white;
            text-decoration:none;
            font-size:14px;
            font-weight:700;
            text-align:center;

            overflow:hidden;
        }

        .bouton-contact .icone-reseau{
            display:block;
            width:22px !important;
            height:22px !important;
            min-width:22px;
            max-width:22px;
            min-height:22px;
            max-height:22px;
            flex:0 0 22px;
        }

        .bouton-contact .icone-reseau path{
            width:auto;
            height:auto;
        }

        .bouton-whatsapp{
            background:#25D366;
        }

        .bouton-facebook{
            background:#1877F2;
        }

        .bouton-email{
            background:linear-gradient(135deg,#929ef7,#e56cab);
        }

    .bouton-contact:hover {
        transform: translateY(-3px);
        filter: saturate(1.06);
        box-shadow: 0 13px 24px rgba(0, 0, 0, .16);
    }

    .bouton-whatsapp {
        background: linear-gradient(135deg, #20b957, #25d366);
    }

    .bouton-facebook {
        background: linear-gradient(135deg, #165fca, #1877f2);
    }

    .bouton-email {
        background: linear-gradient(135deg, #929ef7, #e56cab);
    }

    /* Carte secondaire */

    .carte-disponibilite-contact {
        position: relative;
        padding: clamp(22px, 4vw, 34px);
        background:
            radial-gradient(
                circle at top right,
                rgba(255, 255, 255, .55),
                transparent 38%
            ),
            linear-gradient(145deg, #263b72, #5665a8);
        color: #ffffff;
    }

    .carte-disponibilite-contact::after {
        content: "";
        position: absolute;
        right: -55px;
        bottom: -65px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .decor-contact {
        position: relative;
        z-index: 2;
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        margin-bottom: 20px;
        border-radius: 18px;
        background: rgba(255, 255, 255, .15);
        font-size: 28px;
        backdrop-filter: blur(8px);
    }

    .carte-disponibilite-contact h2 {
        position: relative;
        z-index: 2;
        margin: 0 0 15px;
        font-size: clamp(24px, 3vw, 32px);
        line-height: 1.2;
    }

    .carte-disponibilite-contact > p {
        position: relative;
        z-index: 2;
        margin: 0 0 24px;
        color: rgba(255, 255, 255, .84);
        font-size: 15px;
        line-height: 1.7;
    }

    .petites-infos-contact {
        position: relative;
        z-index: 2;
        display: grid;
        gap: 13px;
    }

    .petites-infos-contact > div {
        display: flex;
        gap: 11px;
        padding: 13px;
        border-radius: 13px;
        background: rgba(255, 255, 255, .1);
    }

    .petites-infos-contact > div > span {
        flex: 0 0 auto;
        font-size: 20px;
    }

    .petites-infos-contact p {
        margin: 0;
        color: rgba(255, 255, 255, .8);
        font-size: 13px;
        line-height: 1.5;
    }

    .petites-infos-contact strong {
        display: block;
        margin-bottom: 2px;
        color: #ffffff;
        font-size: 14px;
    }

    .liens-secondaires-contact {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 22px;
    }

    .liens-secondaires-contact a {
        padding: 8px 11px;
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 999px;
        color: #ffffff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition:
            background .2s ease,
            color .2s ease;
    }

    .liens-secondaires-contact a:hover {
        background: #ffffff;
        color: #263b72;
    }

    /* Tablette */

    @media (max-width: 900px) {
        .conteneur-contact {
            grid-template-columns: 1fr;
        }

        .carte-disponibilite-contact {
            min-height: auto;
        }
    }

    /* Téléphone */

    @media (max-width: 600px) {
        .page-contact {
            padding: 10px 0 28px;
        }

        .entete-contact {
            margin-bottom: 24px;
        }

        .entete-contact h1 {
            font-size: 31px;
        }

        .carte-contact,
        .carte-disponibilite-contact {
            border-radius: 17px;
        }

        .carte-contact {
            padding: 20px 16px;
        }

        .titre-carte-contact {
            align-items: flex-start;
        }

        .icone-carte-contact {
            width: 45px;
            height: 45px;
            font-size: 22px;
        }

        .introduction-contact {
            font-size: 15px;
            line-height: 1.7;
        }

        .grille-infos-contact {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .boutons-contact {
            flex-direction: column;
        }

        .bouton-contact {
            width: 100%;
        }

        .carte-disponibilite-contact {
            padding: 22px 17px;
        }

        .liens-secondaires-contact {
            flex-direction: column;
        }

        .liens-secondaires-contact a {
            text-align: center;
        }
    }

    /* Très petit écran */

    @media (max-width: 380px) {
        .entete-contact h1 {
            font-size: 27px;
        }

        .carte-contact,
        .carte-disponibilite-contact {
            padding: 17px 13px;
        }

        .info-contact {
            padding: 13px;
        }

        .titre-carte-contact h2 {
            font-size: 23px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .info-contact,
        .bouton-contact {
            transition: none;
        }

        .info-contact:hover,
        .bouton-contact:hover {
            transform: none;
        }
    }

        @media(max-width:850px){
    .boutons-contact{
        grid-template-columns:1fr;
    }

    .bouton-contact{
        width:100%;
        min-height:48px;
        justify-content:center;
    }
}

@media(max-width:480px){
    .bouton-contact{
        padding:11px 12px;
        font-size:13px;
    }

    .bouton-contact .icone-reseau{
        width:20px !important;
        height:20px !important;
        min-width:20px;
        max-width:20px;
        min-height:20px;
        max-height:20px;
        flex-basis:20px;
    }
}
</style>

@endsection