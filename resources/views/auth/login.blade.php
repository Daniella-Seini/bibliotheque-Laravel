<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion administratrice</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Arial, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#fdebf6,#eef1ff);
        }

        .carte-login{
            width:420px;
            background:white;
            padding:35px;
            border-radius:22px;
            box-shadow:0 8px 25px rgba(0,0,0,.10);
        }

        .logo-login{
            text-align:center;
            margin-bottom:25px;
        }

        .logo-login div{
            font-size:45px;
            margin-bottom:10px;
        }

        .logo-login h1{
            color:#263b72;
            font-size:26px;
        }

        .logo-login p{
            color:#777;
            margin-top:8px;
        }

        .message-erreur{
            background:#fde2e2;
            color:#c0392b;
            padding:12px;
            border-radius:10px;
            margin-bottom:15px;
            text-align:center;
        }

        form{
            display:flex;
            flex-direction:column;
            gap:15px;
        }

        label{
            font-weight:bold;
            color:#263b72;
        }

        input{
            padding:13px;
            border:1px solid #ddd;
            border-radius:10px;
            font-size:15px;
        }

        button{
            background:#e56cab;
            color:white;
            border:none;
            padding:14px;
            border-radius:10px;
            font-weight:bold;
            cursor:pointer;
            margin-top:10px;
        }

        button:hover{
            background:#d94f9b;
        }

        .retour{
            display:block;
            text-align:center;
            margin-top:18px;
            color:#263b72;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="carte-login">

    <div class="logo-login">
        <div>📚</div>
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

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required>

        <button type="submit">Se connecter</button>
    </form>

    <a class="retour" href="/">← Retour au site</a>

</div>

</body>
</html>