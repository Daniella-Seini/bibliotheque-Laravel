@extends('layouts.app')

@section('contenu')
    

    <section class="a-propos">

        <div>

            <h2>À propos de la Bibliothèque Roulante</h2>

            <p> 
                LEKEUFACK KAMAHA Lorena Nolwen, née le 02 novembre 2006 à Douala, est une étudiante et écrivaine camerounaise engagée
                dans la promotion de la littérature et la sensibilisation aux enjeux environnementaux. 
                Elle publie dès l’adolescence ses premières œuvres sur Wattpad, dont un recueil de nouvelles inspirés 
                de tragédies humaines et écologiques de son pays.
                En 2025, elle fait partie des lauréats de la 40e édition du Prix du Jeune Écrivain avec sa nouvelle “Prémonition”, publiée chez Robert Laffont.
                Son engagement climatique s’affirme particulièrement à travers sa nouvelle “Je vous écris de MBANGA-PONGO”, finaliste du Prix Clim’art Création & Conscience 2025 et exposée au Consulat Voltaire à Paris du 18 Octobre au 1er Novembre 2025.
                 À travers ce texte, elle interroge les conséquences de la pollution et des catastrophes environnementales sur les populations locales.
                Couronnée Miss Littérature Cameroun 2024-2026, puis Miss Littérature Afrique 2025, elle développe des actions concrètes de médiation culturelle, notamment avec la création de la “Bibliothèque roulante de Lorena Nolwen”, ainsi que des ateliers de lecture et d’écriture destinés aux jeunes et aux publics vulnérables.

            </p>

        </div>
        <h3> Quelques clichés 👌❤️💫</h3>
        <div class="grille-cliche">
            <div class="carte-cliche">
                <img src="{{ asset('images/cliche6.jpeg') }}" alt="cliche">    
            </div>

            <div class="carte-cliche">
                <img src="{{ asset('images/cliche5.jpeg') }}" alt="cliche">  
            </div>

            <div class="carte-cliche">
                <img src="{{ asset('images/cliche4.jpeg') }}" alt="cliche">  
            </div>

            <div class="carte-cliche">
                <img src="{{ asset('images/cliche3.jpeg') }}" alt="cliche">  
            </div>

           <div class="carte-cliche">
                <img src="{{ asset('images/cliche2.jpeg') }}" alt="cliche">
                 
            </div>

            <div class="carte-cliche">
                <img src="{{ asset('images/cliche1.jpeg') }}" alt="cliche">
                 
            </div>
        </div>

       

    </section>
    <style>
        .a-propos{

            background:rgba(255,255,255,.75);

            margin:25px 70px;

            padding:35px;

            border-radius:18px;

            display:grid;

            gap:35px;

            align-items:center;

       }

        .a-propos h2{

            font-size:28px;

            margin-bottom:18px;

        }

        .a-propos p{

            font-size:18px;

            line-height:1.7;

        }
        .image-a-propos{
            width:100%;
            height:240px;
            object-fit:cover;
            border-radius:15px;
        }

        .raccourcis{

            padding:20px 70px 45px;

            display:grid;

            grid-template-columns:repeat(4,1fr);

            gap:20px;

        }

        .raccourci{

            background:white;

            padding:28px 20px;

            border-radius:14px;

            text-align:center;

            box-shadow:0 6px 18px rgba(0,0,0,.08);

        }

        .icone{

            font-size:45px;

            margin-bottom:15px;

        }

        .newsletter{

            background:#f9d8ec;

            padding:25px 70px;

            display:flex;

            justify-content:center;

            align-items:center;

            gap:15px;

        }

        .newsletter input{

            padding:14px;

            width:320px;

            border:1px solid #ccc;

            border-radius:6px;

        }

        .newsletter button{

            padding:14px 30px;

            border:none;

            background:#e56cab;

            color:white;

            border-radius:6px;

            font-weight:bold;

        }
        .grille-cliche{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .carte-cliche{
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,.08);
        }

        .carte-cliche img{
            width:100%;
            height:300px;
            object-fit:cover;
        }

        .carte-livre h4{
            padding:15px 15px 5px;
        }

    </style>
@endsection