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

    height:75px;

    background:white;

    display:flex;

    align-items:center;

    justify-content:space-between;

    padding:0 70px;

    box-shadow:0 2px 12px rgba(0,0,0,0.08);

}

.logo{

    display:flex;

    align-items:center;

    gap:12px;

    font-size:24px;

    font-weight:700;

    color:#263b72;

}

.icone-logo{

    width:42px;

    height:42px;

    background:#e56cab;

    border-radius:8px;

    display:flex;

    align-items:center;

    justify-content:center;

    color:white;

    font-size:24px;

}

.menu a{

    text-decoration:none;

    color:#25273b;

    margin:0 16px;

    font-size:16px;

    font-weight:500;

}

.menu a.actif{

    color:#e56cab;

    border-bottom:3px solid #e56cab;

    padding-bottom:23px;

}

.recherche{

    padding:12px 18px;

    border:1px solid #ddd;

    border-radius:12px;

    outline:none;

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

.banniere{

    padding:45px 70px;

    text-align:center;

    background:linear-gradient(rgba(255,255,255,.45),rgba(255,255,255,.25));

}

.titre-banniere{

    background:rgba(255,255,255,.75);

    max-width:900px;

    margin:auto;

    padding:25px;

    border-radius:18px;

    font-size:38px;

    font-weight:500;

    color:#30344f;

}

.section-livres{

    padding:45px 70px;

    text-align:center;

}

.liste-livres{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:25px;

    margin-top:25px;

}

.carte-livre{

    background:white;

    border-radius:12px;

    padding:12px;

    box-shadow:0 8px 20px rgba(0,0,0,.09);

}

.image-livre{

    height:190px;

    border-radius:10px;

    background:linear-gradient(135deg,#b9d6ff,#f8c5dc);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:55px;

}

.carte-livre h3{

    margin-top:14px;

    font-size:18px;

    color:#27314c;

}

.carte-livre p{

    margin-top:6px;

    color:#777;

}

.bouton{

    display:inline-block;

    margin-top:25px;

    background:#e56cab;

    color:white;

    text-decoration:none;

    padding:13px 55px;

    border-radius:8px;

    font-weight:600;

}

.a-propos{

    background:rgba(255,255,255,.75);

    margin:25px 70px;

    padding:35px;

    border-radius:18px;

    display:grid;

    grid-template-columns:1fr 1fr;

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

.pied-page{

    background:#c9cdfb;

    text-align:center;

    padding:25px;

    color:#333;

}

@media(max-width:900px){

    .entete{

        padding:15px;

        flex-direction:column;

        height:auto;

        gap:15px;

    }

    .menu{

        display:flex;

        flex-wrap:wrap;

        justify-content:center;

    }

    .liste-livres,

    .raccourcis,

    .a-propos{

        grid-template-columns:1fr;

    }

    .banniere,

    .section-livres,

    .a-propos,

    .raccourcis,

    .newsletter{

        padding-left:20px;

        padding-right:20px;

        margin-left:20px;

        margin-right:20px;

    }

   
}
.banniere{
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}
.image-banniere{
    position:absolute;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:1;
}

.titre-banniere{
    position:relative;
    z-index:2;
    background:rgba(255,255,255,.75);
    max-width:900px;
    padding:25px;
    border-radius:18px;
    font-size:38px;
    font-weight:500;
    color:#30344f;
}
.image-livre img {
       width: 80%;
    height: 186px;
    object-fit: cover;
}
.bouton-description{
    display: block;
    width: max-content;
    margin: 13px 50px 8px;
    padding: 9px 17px;
    background: #929ef7;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
}

.bouton-description:hover{
    background:#d94f9b;
}


</style>

</head>

<body>

<header class="entete">

    <div class="logo">

        <div class="icone-logo">📖</div>

        <div>Bibliothèque<br>Roulante</div>

    </div>

    <nav class="menu" style = "display: flex;
        align-items: baseline;">

        <a href="#" class="actif">Accueil</a>

        <a href="/livres">Livres</a>
        
        <a href="/propos">propos</a>

        <a href="/planning">Planning</a>

        <a href="/carte">Carte</a>

        <a href="/contact">Contact</a>

        <a href="/admin/login">
            <div class="admin"> A  </div>
        </a>

        

        

    </nav>

    

</header>

<section class="banniere">
    <img src ="{{asset('images/img3.jpeg')}}" alt ="banniere" >
</section>

<section class="section-livres">
    <h1 style="text-align:center;margin-bottom:30px;">
        📚 Notre Catalogue
    </h1>

    <div class="liste-livres">
        @foreach($livres as $livre)
            <div class="carte-livre">

                <div class="image-livre">
                    <img src="{{ asset('images/' . $livre->image) }}" alt="{{ $livre->titre }}">
                </div>

                <h3>{{ $livre->titre }}</h3>

                <p>{{ $livre->auteur }}</p>
                <a href="{{ route('livres.show', $livre->id) }}" class="bouton-description">
                    Voir description
                </a>

            </div>
        @endforeach

        
    </div >

    <a href="/livres" class="bouton">Voir tous les livres ›</a>

</section>

<section class="a-propos">

    <div>

        <h2>À propos de la Bibliothèque Roulante</h2>

        <p>

            La Bibliothèque Roulante  de LEKEUFACK KAMAHA NOLWEN est un service de bibliotheque  qui 
            permet de rapprocher la lecture des populations de differents quartiers populaire de Douala. <br>
            Née le 02 novembre 2006 à Douala,  elle est une étudiante et écrivaine camerounaise engagée
            dans la promotion de la littérature et la sensibilisation aux enjeux environnementaux. <br>
            Elle publie dès l’adolescence ses premières œuvres sur Wattpad, dont un recueil de nouvelles inspirés 
            de tragédies humaines et écologiques de son pays.<br>
            

        </p>

        <a href="/propos" class="bouton">En savoir plus ›</a>

    </div>

    <div class="image-a-propos">
        <img src ="{{asset('images/img1.jpeg')}}" alt ="livre"  style="
            WIDTH: 357PX;
            position: relative;
            padding: 10px 33px;
            top: -90px;
            left: 125px;"

        >
    </div>

</section>

<section class="raccourcis">

    <div class="raccourci">

        <div class="icone">📚</div>

        <h3><a href="/livres" style ="text-decoration: none;">livres</a></h3>

        <p>Découvrez notre collection de livres</p>

    </div>

    <div class="raccourci">

        <div class="icone">📅</div>

        <h3><a href="/planning" style ="text-decoration: none;">planning</a></h3>

        <p>Consultez le planning des passages</p>

    </div>

    <div class="raccourci">

        <div class="icone">📍</div>

        <h3><a href="/carte" style ="text-decoration: none;">Carte</a></h3>

        <p>Visualisez les quartiers desservis</p>

    </div>

    <div class="raccourci">

        <div class="icone">✉️</div>

        <h3><a href="/contact" style ="text-decoration: none;">Contact</a></h3>

        <p>Contactez-nous pour toute question</p>

    </div>

</section>

    <!--<section class="newsletter">

        <p>Restez informé(e) des prochaines étapes</p>

        <input type="email" placeholder="Votre adresse email...">

        <button>S’abonner</button>

    </section> -->

<footer class="pied-page">

    © 2026 Bibliothèque Roulante - Tous droits réservés

</footer>

</body>

</html>