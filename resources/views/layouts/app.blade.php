<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque Roulante</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Arial, sans-serif;
        }

        body{
            background:linear-gradient(180deg,#fdebf6,#eef1ff);
            color:#2f3142;
        }

        .entete{
            background:white;
            min-height:75px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:15px 70px;
            box-shadow:0 2px 12px rgba(0,0,0,0.08);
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
        .logo{
            display:flex;
            align-items:center;
            gap:12px;
            font-size:22px;
            font-weight:700;
            color:#263b72;
        }

        .icone-logo{
            width:42px;
            height:42px;
            background:#e56cab;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-size:22px;
        }

        .menu a{
            text-decoration:none;
            color:#25273b;
            margin:0 14px;
            font-size:16px;
            font-weight:500;
        }

        .menu a:hover{
            color:#e56cab;
        }

        .contenu{
            min-height:70vh;
            padding:45px 70px;
        }

        .pied-page{
            background:#c9cdfb;
            text-align:center;
            padding:25px;
            color:#333;
        }
        .admin{

            width:48px;

            height:48px;

            border-radius:50%;

            background:#e56cab;

            color:white;

            display:flex;

            align-items:center;

            justify-content:center;

            font-weight:bold;

            font-size:20px;

        }

        @media(max-width:900px){
            .entete{
                flex-direction:column;
                gap:15px;
                padding:15px;
            }

            .menu{
                display:flex;
                flex-wrap:wrap;
                justify-content:center;
                gap:10px;
            }

            .menu a{
                margin:0 5px;
            }

            .contenu{
                padding:25px 20px;
            }

   

        }
    </style>
</head>

<body>

<header class="entete">

    <div class="logo">
        <div class="icone-logo">📖</div>
        <div>Bibliothèque<br>Roulante</div>
    </div>

    <nav class="menu"  style = "display: flex;
        align-items: baseline;">
        <a href="/">Accueil</a>
        <a href="/livres">Livres</a>
        <a href="/planning">Planning</a>
        <a href="/carte">Carte</a>
        <a href="/contact">Contact</a>
       <a href="/admin/login">
            <div class="admin"> A  </div>
        </a>
        @if(session()->has('admin_connecte'))
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button class="bouton-deconnexion" type="submit">Déconnexion</button>
            </form>
        @endif


    </nav>

</header>

<main class="contenu">
    @yield('contenu')
</main>

<footer class="pied-page">
    © 2026 Bibliothèque Roulante - Tous droits réservés
</footer>

</body>
</html>