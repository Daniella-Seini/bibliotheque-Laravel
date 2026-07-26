<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/app.css')}}">
    <title>Bibliothèque Roulante</title>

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
            max-width:100%;
            min-height:100%;
            overflow-x:hidden;
        }

        body{
            background:linear-gradient(180deg,#fdebf6,#eef1ff);
            color:#2f3142;
        }

        img,
        video,
        iframe{
            display:block;
            max-width:100%;
        }

        .entete-accueil{
            width:100%;
            min-height:76px;
            padding:12px clamp(16px,5vw,70px);
            background:#ffffff;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:24px;
            position:relative;
            z-index:1000;
            box-shadow:0 2px 12px rgba(0,0,0,.08);
        }

        .logo-accueil{
            display:flex;
            align-items:center;
            gap:10px;
            color:#263b72;
            text-decoration:none;
            font-weight:800;
            flex-shrink:0;
        }

        .petit-logo{
            width:38px;
            height:38px;
            min-width:38px;
            max-width:38px;
            object-fit:cover;
            border-radius:9px;
            display:block;
        }

        .texte-logo{
            font-size:22px;
            line-height:1.05;
            color:#263b72;
        }

        .menu-accueil{
            display:flex;
            align-items:center;
            justify-content:flex-end;
            gap:24px;
        }

        .menu-accueil a{
            position:relative;
            color:#25273b;
            text-decoration:none;
            font-size:16px;
            font-weight:500;
            white-space:nowrap;
            padding:12px 0;
            transition:color .2s ease;
        }

        .menu-accueil a:hover,
        .menu-accueil a.actif{
            color:#e56cab;
        }

        .menu-accueil a.actif::after{
            content:"";
            position:absolute;
            left:0;
            right:0;
            bottom:2px;
            height:3px;
            border-radius:5px;
            background:#e56cab;
        }

        .acces-admin{
            width:44px;
            height:44px;
            padding:0 !important;
            border-radius:50%;
            background:#e56cab;
            color:white !important;
            display:grid;
            place-items:center;
            font-weight:bold;
            flex-shrink:0;
        }

        .acces-admin::after{
            display:none;
        }

        .bouton-menu{
            display:none;
            border:none;
            border-radius:10px;
            padding:10px 14px;
            background:#263b72;
            color:white;
            font-size:15px;
            font-weight:bold;
            cursor:pointer;
        }
        .contenu{
            width:100%;
            min-height:70vh;
            padding:45px 70px;
        }

        .contenu > *{
            min-width:0;
        }

        .contenu img,
        .contenu video,
        .contenu iframe{
            max-width:100%;
            height:auto;
        }

        .bouton{
            display:inline-block;
            margin-top:25px;
            padding:13px 55px;
            background:#e56cab;
            color:white;
            text-decoration:none;
            border-radius:8px;
            font-weight:600;
            text-align:center;
            transition:background .2s ease;
        }

        .bouton:hover{
            background:#d94f9b;
        }

        .bouton-deconnexion{
            background:#e74c3c;
            color:white;
            border:none;
            padding:10px 15px;
            border-radius:8px;
            font-weight:bold;
            cursor:pointer;
        }


        .pied-page{
            width:100%;
            background:#c9cdfb;
            text-align:center;
            padding:25px 16px;
            color:#333;
            line-height:1.5;
            overflow-wrap:anywhere;
        }

        @media(max-width:850px){

            .entete-accueil{
                flex-wrap:wrap;
                padding:11px 16px;
                gap:10px;
            }

            .bouton-menu{
                display:inline-flex;
                align-items:center;
                justify-content:center;
                margin-left:auto;
            }

            .menu-accueil{
                display:none;
                width:100%;
                flex-direction:row;
                flex-wrap:wrap;
                justify-content:center;
                align-items:center;
                gap:6px 18px;
                padding:14px 4px 5px;
                border-top:1px solid #eeeeee;
            }

            .menu-accueil.ouvert{
                display:flex;
            }

            .menu-accueil a{
                font-size:14px;
                padding:9px 3px;
            }

            .acces-admin{
                width:38px;
                height:38px;
            }

            .contenu{
                padding:28px 20px;
            }
        }


        @media(max-width:480px){

            .entete-accueil{
                padding:10px 12px;
            }

            .logo-accueil{
                max-width:calc(100% - 105px);
                gap:8px;
            }

            .petit-logo{
                width:32px;
                height:32px;
                min-width:32px;
                max-width:32px;
            }

            .texte-logo{
                font-size:15px;
            }

            .bouton-menu{
                padding:8px 10px;
                font-size:13px;
            }

            .menu-accueil{
                justify-content:flex-start;
                gap:4px 13px;
            }

            .menu-accueil a{
                font-size:13px;
            }

            .acces-admin{
                width:34px;
                height:34px;
                font-size:13px;
            }

            .contenu{
                padding:20px 12px;
            }

            .bouton{
                width:100%;
                padding:12px 15px;
            }

            .pied-page{
                padding:18px 12px;
                font-size:13px;
            }
        }


        @media(max-width:350px){

            .texte-logo{
                font-size:14px;
            }

            .petit-logo{
                width:30px;
                height:30px;
                min-width:30px;
                max-width:30px;
            }

            .bouton-menu{
                padding:7px 8px;
                font-size:12px;
            }

            .menu-accueil a{
                font-size:12px;
            }
        }
    </style>
</head>

<body>

<header class="entete-accueil">

    <a href="/" class="logo-accueil">
        <img
            src="{{ asset('images/img2.jpeg') }}"
            alt="Logo Bibliothèque Roulante"
            class="petit-logo"
        >

        <span class="texte-logo">
            Bibliothèque Roulante
        </span>
    </a>

    <button
        type="button"
        class="bouton-menu"
        id="boutonMenuPublic"
        aria-expanded="false"
        aria-controls="menuPublic"
    >
        ☰ Menu
    </button>

    <nav class="menu-accueil" id="menuPublic">

        <a href="/" class="{{ request()->is('/') ? 'actif' : '' }}">
            Accueil
        </a>

        <a href="/livres" class="{{ request()->is('livres*') ? 'actif' : '' }}">
            Livres
        </a>

        <a href="/propos" class="{{ request()->is('propos') ? 'actif' : '' }}">
            À propos
        </a>

        <a href="/planning" class="{{ request()->is('planning') ? 'actif' : '' }}">
            Planning
        </a>

        <a href="/carte" class="{{ request()->is('carte') ? 'actif' : '' }}">
            Carte
        </a>

        <a href="/contact" class="{{ request()->is('contact') ? 'actif' : '' }}">
            Contact
        </a>

        <a href="/admin/login" class="acces-admin">
            A
        </a>

    </nav>

</header>

<main class="contenu">
    @yield('contenu')
</main>

<footer class="pied-page">
    © 2026 Bibliothèque Roulante - Tous droits réservés , Developpé par wscale.
</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boutonMenu = document.getElementById('boutonMenuPublic');
    const menu = document.getElementById('menuPublic');

    if (!boutonMenu || !menu) {
        return;
    }

    boutonMenu.addEventListener('click', function () {
        const estOuvert = menu.classList.toggle('ouvert');

        boutonMenu.setAttribute(
            'aria-expanded',
            estOuvert ? 'true' : 'false'
        );

        boutonMenu.textContent = estOuvert
            ? '✕ Fermer'
            : '☰ Menu';
    });

    menu.querySelectorAll('a').forEach(function (lien) {
        lien.addEventListener('click', function () {
            if (window.innerWidth <= 850) {
                menu.classList.remove('ouvert');
                boutonMenu.setAttribute('aria-expanded', 'false');
                boutonMenu.textContent = '☰ Menu';
            }
        });
    });
});
</script>
</body>
</html>