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

            .sidebar{
                left:-260px;
                position:fixed;
                z-index:1000;
            }

            .sidebar.active{
                left:0;
            }

            .content{
                margin-left:0;
            }

            .menu-btn{
                display:block;
            }
        }
    </style>
</head>

<body>

<!-- BUTTON MOBILE -->
<div class="menu-btn" onclick="toggleMenu()">☰ Menu</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <h2>📊 Admin</h2>

    <a href="/admin">🏠 Dashboard</a>
    <a href="/admin/livres/create">➕ Ajouter livre</a>
    <a href="/admin/livres">📚 Gérer livres</a>
    <a href="/admin/horaires">🕒 Horaires</a>
    <hr>

    <a class="home" href="/">🏠 Site public</a>

    <form action="/logout" method="POST">
        @csrf
        <button class="logout">🚪 Déconnexion</button>
    </form>

</div>

<!-- CONTENT -->
<div class="content">
    @yield('contenu')
</div>

<script>
function toggleMenu(){
    document.getElementById('sidebar').classList.toggle('active');
}
</script>

</body>
</html>