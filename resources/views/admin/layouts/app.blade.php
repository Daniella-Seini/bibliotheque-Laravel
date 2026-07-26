<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            font-family:Arial;
            display:flex;
        }

        /* SIDEBAR */
        .sidebar{
            width:175px;
            height:100vh;
            background:#2c3e50;
            color:white;
            position:fixed;
            padding:20px;
            transition:0.3s;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:12px;
            margin:8px 0;
            border-radius:6px;
        }

        .sidebar a:hover{
            background:#34495e;
        }

        .content{
            margin-left:240px;
            padding:20px;
            width:100%;
        }
        .titre-admin{
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:20px;
        }

        .titre-admin h2{
            margin:0;
            color:white;
            font-size:24px;
        }

        .logo-sidebar-admin{
            display:block;
            width:42px;
            height:42px;
            min-width:42px;
            max-width:42px;
            object-fit:cover;
            border-radius:10px;
            background:white;
            padding:3px;
        }

        .logout{
            background:#e74c3c;
            border:none;
            width:100%;
            padding:10px;
            color:white;
            cursor:pointer;
            margin-top:10px;
        }

        .home{
            background:#27ae60;
        }

        /* MOBILE */
        .menu-btn{
            display:none;
            background:#2c3e50;
            color:white;
            padding:10px;
            cursor:pointer;
        }

       @media(max-width:768px){

            body{
                display:block;
            }

            /* Bouton Menu */

            .menu-btn{
                display:flex;
                align-items:center;
                justify-content:center;

                position:sticky;
                top:0;
                z-index:3000;

                width:100%;
                min-height:48px;
                padding:11px 14px;

                border:none;
                background:#2c3e50;
                color:white;

                font-size:15px;
                font-weight:bold;
                cursor:pointer;
            }

            /* Sidebar fermée */

            .sidebar{
                display:none;

                position:sticky;
                top:48px;
                left:0;

                width:100%;
                height:auto;
                padding:11px;

                background:#2c3e50;
                color:white;

                box-sizing:border-box;
                overflow:visible;
                z-index:2500;

                box-shadow:0 8px 20px rgba(0,0,0,.18);
            }

            /* Sidebar ouverte */

            .sidebar.active{
                display:block;
            }

            /* Le titre Admin est masqué sur mobile
            pour laisser davantage d’espace aux liens */

            .sidebar .titre-admin{
                display:none;
            }

            /* Liens affichés horizontalement */

            .liens-sidebar{
                width:100%;

                display:flex;
                flex-direction:row;
                flex-wrap:wrap;
                align-items:center;
                justify-content:center;

                gap:7px;
            }

            .liens-sidebar a{
                display:inline-flex;
                align-items:center;
                justify-content:center;

                width:auto;
                min-height:auto;

                margin:0;
                padding:8px 10px;

                border-radius:7px;
                background:#34495e;
                color:white;

                text-decoration:none;
                font-size:12px;
                white-space:nowrap;
            }

            .liens-sidebar a:hover{
                background:#415b73;
            }

            .liens-sidebar hr{
                display:none;
            }

            .liens-sidebar .home{
                margin:0;
                background:#27ae60;
            }

            .liens-sidebar form{
                display:inline-flex;
                width:auto;
                margin:0;
            }

            .liens-sidebar .logout{
                width:auto;
                min-height:auto;
                margin:0;
                padding:8px 10px;

                border:none;
                border-radius:7px;

                background:#e74c3c;
                color:white;

                font-size:12px;
                white-space:nowrap;
                cursor:pointer;
            }

            .content{
                width:100%;
                max-width:100%;
                margin-left:0;
                padding:20px 12px;
                box-sizing:border-box;
            }
        }
        @media(max-width:420px){

            .liens-sidebar{
                justify-content:flex-start;
                gap:6px;
            }

            .liens-sidebar a,
            .liens-sidebar .logout{
                padding:7px 9px;
                font-size:11px;
            }
        }
    </style>
</head>

<body>

<!-- BUTTON MOBILE -->
<div class="menu-btn" onclick="toggleMenu()">☰ Menu</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <div class="titre-admin">
        <img
            src="{{ asset('images/img2.jpeg') }}"
            alt="Logo Bibliothèque Roulante"
            class="logo-sidebar-admin"
        >

        <h2>Admin</h2>
    </div>

    <div class="liens-sidebar">
        <a href="/admin">🏠 Dashboard</a>
        <a href="/admin/livres/create">➕ Ajouter livre</a>
        <a href="/admin/livres">📚 Gérer livres</a>
        <a href="/admin/horaires">🕒 Horaires</a>
        <a href="/admin/emprunts">📖 Gérer Emprunts</a>

        <hr>

        <a class="home" href="/">🏠 Site public</a>

        <form action="/logout" method="POST">
            @csrf

            <button type="submit" class="logout">
                🚪 Déconnexion
            </button>
        </form>
    </div>

</div>

<!-- CONTENT -->
<div class="content">
    @yield('contenu')
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const sidebar = document.getElementById('sidebar');
        const menuButton = document.querySelector('.menu-btn');

        if (!sidebar || !menuButton) {
            return;
        }

        function ouvrirFermerMenu() {
            const ouvert = sidebar.classList.toggle('active');

            menuButton.textContent = ouvert
                ? '✕ Fermer'
                : '☰ Menu';
        }

        function fermerMenu() {
            sidebar.classList.remove('active');
            menuButton.textContent = '☰ Menu';
        }

        menuButton.addEventListener('click', function (event) {
            event.stopPropagation();
            ouvrirFermerMenu();
        });

        /*
        * Sur ordinateur ou dans l’outil de simulation :
        * le menu disparaît quand le curseur quitte la barre.
        */
        sidebar.addEventListener('mouseleave', function () {
            if (window.innerWidth <= 768) {
                fermerMenu();
            }
        });

        /*
        * Sur téléphone :
        * le menu se ferme lorsqu’on clique ailleurs.
        */
        document.addEventListener('click', function (event) {
            if (
                window.innerWidth <= 768 &&
                sidebar.classList.contains('active') &&
                !sidebar.contains(event.target) &&
                !menuButton.contains(event.target)
            ) {
                fermerMenu();
            }
        });

        /*
        * Fermer après le choix d’une page.
        */
        sidebar.querySelectorAll('a').forEach(function (lien) {
            lien.addEventListener('click', fermerMenu);
        });

        /*
        * Réinitialiser lors du retour sur ordinateur.
        */
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                menuButton.textContent = '☰ Menu';
            }
        });

    });
</script>


</body>
</html>