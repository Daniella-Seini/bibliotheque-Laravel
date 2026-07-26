<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Connexion administratrice</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Arial, sans-serif;
        }

        html,
        body{
            width:100%;
            min-height:100%;
        }

        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(229,108,171,.20),
                    transparent 35%
                ),
                radial-gradient(
                    circle at bottom right,
                    rgba(146,158,247,.22),
                    transparent 35%
                ),
                linear-gradient(135deg,#fdebf6,#eef1ff);

            color:#2f3142;
        }

        .page-login{
            width:100%;
            max-width:980px;
            display:grid;
            grid-template-columns:minmax(0,1fr) minmax(350px,420px);
            align-items:stretch;
            border-radius:26px;
            overflow:hidden;

            box-shadow:
                0 24px 65px rgba(38,59,114,.16),
                0 6px 18px rgba(0,0,0,.06);
        }

        /* Partie présentation */

        .presentation-login{
            position:relative;
            min-width:0;
            padding:55px 48px;

            display:flex;
            flex-direction:column;
            justify-content:center;

            background:
                radial-gradient(
                    circle at top right,
                    rgba(255,255,255,.18),
                    transparent 35%
                ),
                linear-gradient(145deg,#263b72,#5667ad);

            color:white;
            overflow:hidden;
        }

        .presentation-login::before,
        .presentation-login::after{
            content:"";
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,.07);
        }

        .presentation-login::before{
            width:220px;
            height:220px;
            top:-90px;
            right:-70px;
        }

        .presentation-login::after{
            width:170px;
            height:170px;
            left:-65px;
            bottom:-70px;
        }

        .presentation-login > *{
            position:relative;
            z-index:2;
        }

        .presentation-logo{
            width:72px;
            height:72px;
            margin-bottom:25px;
            padding:5px;

            background:white;
            border-radius:18px;

            object-fit:cover;

            box-shadow:0 14px 30px rgba(0,0,0,.20);
        }

        .presentation-login h2{
            max-width:520px;
            font-size:clamp(30px,4vw,48px);
            line-height:1.12;
        }

        .presentation-login h2 span{
            display:block;
            margin-top:7px;
            color:#f5b8d6;
        }

        .presentation-login p{
            max-width:520px;
            margin-top:20px;
            color:rgba(255,255,255,.83);
            font-size:16px;
            line-height:1.75;
        }

        .points-login{
            display:grid;
            gap:12px;
            margin-top:30px;
        }

        .points-login span{
            display:flex;
            align-items:center;
            gap:10px;
            color:rgba(255,255,255,.90);
            font-size:14px;
        }

        .points-login span::before{
            content:"✓";
            width:22px;
            height:22px;
            flex:0 0 22px;

            display:grid;
            place-items:center;

            border-radius:50%;
            background:rgba(255,255,255,.17);
            color:white;
            font-size:12px;
            font-weight:bold;
        }

        /* Carte de connexion */

        .carte-login{
            width:100%;
            min-width:0;
            padding:42px 38px;
            background:rgba(255,255,255,.97);

            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .logo-login{
            text-align:center;
            margin-bottom:28px;
        }

        .logo-login img{
            display:block;
            width:62px;
            height:62px;
            margin:0 auto 14px;
            padding:4px;

            object-fit:cover;
            border-radius:15px;
            background:white;

            box-shadow:0 9px 22px rgba(38,59,114,.15);
        }

        .logo-login h1{
            margin:0;
            color:#263b72;
            font-size:27px;
            line-height:1.2;
        }

        .logo-login p{
            margin-top:8px;
            color:#777b89;
            font-size:14px;
        }

        .message-erreur{
            margin-bottom:18px;
            padding:13px 15px;

            border-left:4px solid #e74c3c;
            border-radius:0 10px 10px 0;

            background:#fde2e2;
            color:#a93226;

            font-size:14px;
            line-height:1.5;
        }

        form{
            display:flex;
            flex-direction:column;
            gap:17px;
        }

        .champ-login{
            display:flex;
            flex-direction:column;
            gap:8px;
        }

        label{
            color:#263b72;
            font-size:14px;
            font-weight:700;
        }

        input{
            width:100%;
            min-height:48px;
            padding:13px 14px;

            border:1px solid #dcddea;
            border-radius:11px;

            background:#fbfbfe;
            color:#2f3142;

            font-size:15px;
            outline:none;

            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        input:focus{
            border-color:#929ef7;
            background:white;
            box-shadow:0 0 0 4px rgba(146,158,247,.14);
        }

        .zone-mot-de-passe{
            position:relative;
        }

        .zone-mot-de-passe input{
            padding-right:50px;
        }

        .afficher-mot-de-passe{
            position:absolute;
            top:50%;
            right:10px;
            transform:translateY(-50%);

            width:36px;
            height:36px;

            border:none;
            border-radius:8px;

            background:transparent;
            color:#6f7280;

            font-size:18px;
            cursor:pointer;
        }

        .afficher-mot-de-passe:hover{
            background:#f0f1f8;
        }

        .bouton-connexion{
            width:100%;
            min-height:50px;
            margin-top:6px;
            padding:13px 18px;

            border:none;
            border-radius:11px;

            background:linear-gradient(135deg,#e56cab,#929ef7);
            color:white;

            font-size:15px;
            font-weight:800;
            cursor:pointer;

            box-shadow:0 10px 22px rgba(229,108,171,.25);

            transition:
                transform .25s ease,
                box-shadow .25s ease;
        }

        .bouton-connexion:hover{
            transform:translateY(-2px);
            box-shadow:0 14px 28px rgba(229,108,171,.34);
        }

        .retour{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:7px;

            margin-top:21px;

            color:#263b72;
            text-decoration:none;
            font-size:14px;
            font-weight:700;

            transition:
                color .2s ease,
                transform .2s ease;
        }

        .retour:hover{
            color:#e56cab;
            transform:translateX(-3px);
        }

        /* Tablette */

        @media(max-width:850px){
            body{
                align-items:flex-start;
            }

            .page-login{
                max-width:620px;
                grid-template-columns:1fr;
            }

            .presentation-login{
                padding:36px 30px;
            }

            .presentation-login h2{
                font-size:32px;
            }

            .points-login{
                grid-template-columns:repeat(2,minmax(0,1fr));
            }

            .carte-login{
                padding:38px 32px;
            }
        }

        /* Téléphone */

        @media(max-width:520px){
            body{
                padding:12px;
            }

            .page-login{
                border-radius:18px;
            }

            .presentation-login{
                padding:28px 20px;
            }

            .presentation-logo{
                width:56px;
                height:56px;
                margin-bottom:17px;
                border-radius:14px;
            }

            .presentation-login h2{
                font-size:27px;
            }

            .presentation-login p{
                font-size:14px;
                line-height:1.65;
            }

            .points-login{
                grid-template-columns:1fr;
                margin-top:22px;
            }

            .carte-login{
                padding:30px 20px;
            }

            .logo-login img{
                width:54px;
                height:54px;
            }

            .logo-login h1{
                font-size:23px;
            }

            input{
                min-height:46px;
                font-size:14px;
            }
        }

        @media(max-width:350px){
            .presentation-login{
                display:none;
            }

            .carte-login{
                padding:26px 16px;
            }
        }

        @media(prefers-reduced-motion:reduce){
            input,
            .bouton-connexion,
            .retour{
                transition:none;
            }

            .bouton-connexion:hover,
            .retour:hover{
                transform:none;
            }
        }
    </style>
</head>

<body>

<div class="page-login">

    <section class="presentation-login">

        <img
            src="{{ asset('images/img2.jpeg') }}"
            alt="Logo de la Bibliothèque Roulante"
            class="presentation-logo"
        >

        <h2>
            Gérez votre bibliothèque
            <span>simplement et efficacement.</span>
        </h2>

        <p>
            Accédez à votre espace d’administration pour gérer les livres,
            les emprunts, les horaires et les informations de la
            Bibliothèque Roulante.
        </p>

        <div class="points-login">
            <span>Gestion des livres</span>
            <span>Suivi des emprunts</span>
            <span>Mise à jour des horaires</span>
            <span>Administration sécurisée</span>
        </div>

    </section>

    <main class="carte-login">

        <div class="logo-login">

            <img
                src="{{ asset('images/img2.jpeg') }}"
                alt="Logo Bibliothèque Roulante"
            >

            <h1>Bibliothèque Roulante</h1>

            <p>Connexion administratrice</p>

        </div>

        @if(session('erreur'))
            <div class="message-erreur">
                {{ session('erreur') }}
            </div>
        @endif

        <form action="/admin/login" method="POST">
            @csrf

            <div class="champ-login">
                <label for="email">Adresse e-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Entrez votre adresse e-mail"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="champ-login">
                <label for="password">Mot de passe</label>

                <div class="zone-mot-de-passe">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="afficher-mot-de-passe"
                        id="afficherMotDePasse"
                        aria-label="Afficher le mot de passe"
                    >
                        👁
                    </button>
                </div>
            </div>

            <button type="submit" class="bouton-connexion">
                Se connecter
            </button>

        </form>

        <a class="retour" href="/">
            ← Retour au site public
        </a>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const boutonAffichage = document.getElementById('afficherMotDePasse');
    const champMotDePasse = document.getElementById('password');

    if (!boutonAffichage || !champMotDePasse) {
        return;
    }

    boutonAffichage.addEventListener('click', function () {

        const motDePasseVisible =
            champMotDePasse.type === 'text';

        champMotDePasse.type =
            motDePasseVisible ? 'password' : 'text';

        boutonAffichage.textContent =
            motDePasseVisible ? '👁' : '🙈';

        boutonAffichage.setAttribute(
            'aria-label',
            motDePasseVisible
                ? 'Afficher le mot de passe'
                : 'Masquer le mot de passe'
        );
    });

});
</script>

</body>
</html>