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
*{
    box-sizing:border-box;
}

html,
body{
    width:100%;
    max-width:100%;
    margin:0;
    overflow-x:hidden;
}

.entete-accueil{
    width:100%;
    min-height:76px;
    padding:12px clamp(16px, 5vw, 70px);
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
    font-size:clamp(17px,2vw,23px);
    line-height:1.05;
}

.menu-accueil{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:clamp(14px,2.5vw,34px);
}

.menu-accueil a{
    position:relative;
    color:#25273b;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    white-space:nowrap;
    padding:12px 0;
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
    font-weight:bold;
    cursor:pointer;
}

/* Tablette et téléphone */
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
        padding:0 !important;
    }
}

/* Très petits écrans */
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
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:25px;
    margin-top:25px;
}

@media(max-width:1000px){
    .liste-livres{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:560px){
    .liste-livres{
        grid-template-columns:1fr;
        gap:18px;
    }

    .image-livre{
        height:280px;
    }
}
.liste-livres{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:24px;
    margin-top:28px;
}

.carte-livre{
    position:relative;
    min-width:0;
    display:flex;
    flex-direction:column;
    background:rgba(255,255,255,.95);
    border:1px solid rgba(229,108,171,.15);
    border-radius:20px;
    overflow:hidden;
    box-shadow:
        0 10px 30px rgba(38,59,114,.10),
        0 2px 8px rgba(0,0,0,.04);
    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}

.carte-livre::before{
    content:"";
    position:absolute;
    inset:0;
    border-radius:20px;
    pointer-events:none;
    background:linear-gradient(
        135deg,
        rgba(229,108,171,.08),
        transparent 42%,
        rgba(146,158,247,.07)
    );
    opacity:0;
    transition:opacity .35s ease;
}

.carte-livre:hover{
    transform:translateY(-8px);
    border-color:rgba(229,108,171,.35);
    box-shadow:
        0 18px 42px rgba(38,59,114,.18),
        0 5px 14px rgba(0,0,0,.06);
}

.carte-livre:hover::before{
    opacity:1;
}

.zone-image-livre{
    position:relative;
    width:100%;
    height:235px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:18px;
    overflow:hidden;
    background:linear-gradient(
        135deg,
        #b9d6ff 0%,
        #e9ddff 45%,
        #f8c5dc 100%
    );
}

.zone-image-livre::after{
    content:"";
    position:absolute;
    inset:auto -40px -55px auto;
    width:140px;
    height:140px;
    border-radius:50%;
    background:rgba(255,255,255,.28);
}

.zone-image-livre img{
    position:relative;
    z-index:2;
    display:block;
    width:78%;
    height:100%;
    object-fit:contain;
    object-position:center;
    border-radius:10px;
    filter:drop-shadow(0 12px 15px rgba(0,0,0,.18));
    transition:
        transform .45s ease,
        filter .45s ease;
}

.carte-livre:hover .zone-image-livre img{
    transform:scale(1.045) rotate(-1deg);
    filter:drop-shadow(0 16px 19px rgba(0,0,0,.24));
}

.badge-livre{
    position:absolute;
    top:14px;
    right:14px;
    z-index:3;
    padding:7px 11px;
    border-radius:999px;
    background:rgba(255,255,255,.92);
    color:#263b72;
    font-size:11px;
    font-weight:800;
    box-shadow:0 4px 12px rgba(0,0,0,.10);
}

.contenu-carte-livre{
    position:relative;
    z-index:2;
    display:flex;
    flex:1;
    flex-direction:column;
    padding:20px;
}

.categorie-livre{
    display:inline-flex;
    width:max-content;
    max-width:100%;
    margin-bottom:10px;
    padding:5px 10px;
    border-radius:999px;
    background:#fde8f3;
    color:#d94f9b;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.08em;
}

.carte-livre h3{
    margin:0;
    color:#263b72;
    font-size:19px;
    line-height:1.25;
    overflow-wrap:anywhere;
}

.auteur-livre{
    margin-top:8px;
    color:#7a7d8c;
    font-size:13px;
    font-style:italic;
    font-weight: 700;
}


.extrait-description{
    margin-top:14px;
    color:#555866;
    font-size:14px;
    line-height:1.6;

    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.bas-carte-livre{
    margin-top:auto;
    padding-top:18px;
}

.bouton-description{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    width:max-content;
    max-width:100%;
    padding:9px 14px;
    border-radius:9px;
    background:linear-gradient(135deg,#929ef7,#e56cab);
    color:white;
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    box-shadow:0 6px 14px rgba(146,158,247,.25);
    transition:
        transform .25s ease,
        box-shadow .25s ease,
        filter .25s ease;
}

.bouton-description span{
    transition:transform .25s ease;
}

.bouton-description:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(229,108,171,.28);
    filter:saturate(1.08);
}
.badge-disponible{
    color:#167746;
    background:#e0f8ea;
}

.badge-indisponible{
    color:#b42318;
    background:#fee7e5;
}

.bouton-description:hover span{
    transform:translateX(4px);
}

@media(max-width:1100px){
    .liste-livres{
        grid-template-columns:repeat(3,minmax(0,1fr));
    }
}

@media(max-width:850px){
    .liste-livres{
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
    }

    .zone-image-livre{
        height:225px;
    }
}

@media(max-width:560px){
    .liste-livres{
        grid-template-columns:1fr;
        gap:18px;
    }

    .carte-livre{
        max-width:420px;
        width:100%;
        margin:0 auto;
    }

    .zone-image-livre{
        height:260px;
    }

    .contenu-carte-livre{
        padding:18px;
    }

    .carte-livre h3{
        font-size:18px;
    }
}

@media(prefers-reduced-motion:reduce){
    .carte-livre,
    .carte-livre::before,
    .zone-image-livre img,
    .bouton-description,
    .bouton-description span{
        transition:none;
    }

    .carte-livre:hover,
    .bouton-description:hover{
        transform:none;
    }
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
    width:calc(100% - 40px);
    max-width:1200px;
    margin:30px auto;
    padding:35px;
    background:rgba(255,255,255,.82);
    border-radius:18px;
    display:grid;
    grid-template-columns:minmax(0, 1.2fr) minmax(280px, .8fr);
    align-items:center;
    gap:35px;
    overflow:hidden;
    box-shadow:0 8px 24px rgba(0,0,0,.06);
}

.contenu-a-propos{
    min-width:0;
}
.a-propos h2{
    margin-bottom:18px;
    color:#263b72;
    font-size:clamp(24px,3vw,32px);
    line-height:1.2;
    overflow-wrap:anywhere;
}

.a-propos p{
    color:#444;
    font-size:17px;
    line-height:1.75;
    text-align:justify;
    overflow-wrap:anywhere;
}

 .image-a-propos{
    width:100%;
    min-width:0;
    display: flex;
    justify-content: center;
    border-radius:16px;
    overflow:hidden;
    background:#f6e8f2;
}

.image-a-propos img{
    display:block;
    width:100%;
    height:100%;
    max-width:100%;
    object-fit:cover;
    object-position:center;
    
}

/* Tablette */
@media(max-width:900px){
    .a-propos{
        width:calc(100% - 32px);
        grid-template-columns:1fr;
        padding:25px;
        gap:24px;
    }

    .image-a-propos{
        width:100%;
        height:400px;
    }

    .a-propos p{
        font-size:16px;
        text-align:left;
    }
}

/* Téléphone */
@media(max-width:600px){
    .a-propos{
        width:calc(100% - 24px);
        margin:20px auto;
        padding:18px;
        border-radius:14px;
        gap:18px;
    }

    .a-propos h2{
        font-size:23px;
        margin-bottom:14px;
    }

    .a-propos p{
        font-size:15px;
        line-height:1.65;
    }

    .image-a-propos{
        height:310px;
        border-radius:12px;
    }

    .a-propos .bouton{
        display:block;
        width:100%;
        padding:12px 15px;
        text-align:center;
    }
}

/* Très petit téléphone */
@media(max-width:380px){
    .image-a-propos{
        height:260px;
    }

    .a-propos{
        padding:15px;
    }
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

    box-shadow: 0 6px 0px 3px rgb(235 7 211 / 15%);

}
.raccourcis .raccourci::hover{
        transition: all 500ms linear;
        cursor:pointer;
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
    width:100%;
    height:clamp(230px,45vw,520px);
    padding:0;
    margin:0;
    overflow:hidden;
}

.banniere > img{
    display:block;
    width:100%;
    height:100%;
    max-width:100%;
    object-fit:cover;
    object-position:center;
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
.image-livre{
    width:100%;
    height:220px;
    border-radius:10px;
    overflow:hidden;

    background:linear-gradient(
        135deg,
        #b9d6ff,
        #f8c5dc
    );

    display:flex;
    align-items:center;
    justify-content:center;
    padding:12px;
}

.image-livre img{
    display:block;
    width:100%;
    height:100%;
    max-width:100%;
    object-fit:contain;
    object-position:center;
    border-radius:8px;
}
@media(max-width:560px){
    .image-livre{
        height:260px;
        padding:15px;
    }

    .image-livre img{
        width:80%;
    }
}
.bouton-description{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    max-width:100%;
    margin:14px auto 5px;
    padding:10px 16px;
    background:#929ef7;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    text-align:center;
}

.bouton-description:hover{
    background:#d94f9b;
}

/* =====================================
   HERO CAROUSEL PREMIUM
===================================== */

.hero-carousel,
.hero-carousel *{
    box-sizing:border-box;
}

.hero-carousel{
    position:relative;
    width:calc(100% - 40px);
    max-width:1400px;
    min-height:620px;
    margin:30px auto 50px;
    overflow:hidden;
    border-radius:28px;
    background:
        radial-gradient(circle at 18% 20%, rgba(229,108,171,.22), transparent 30%),
        radial-gradient(circle at 82% 80%, rgba(146,158,247,.22), transparent 32%),
        linear-gradient(135deg,#fff8fc,#f2f3ff);
    border:1px solid rgba(229,108,171,.16);
    box-shadow:
        0 25px 70px rgba(38,59,114,.16),
        0 6px 20px rgba(0,0,0,.05);
}

.hero-slides{
    position:relative;
    width:100%;
    min-height:620px;
}

.hero-slide{
    position:absolute;
    inset:0;
    display:grid;
    grid-template-columns:minmax(0,1.05fr) minmax(360px,.95fr);
    align-items:center;
    gap:clamp(35px,6vw,85px);
    padding:clamp(40px,6vw,85px);
    opacity:0;
    visibility:hidden;
    transform:translateX(60px);
    transition:
        opacity .75s ease,
        transform .75s cubic-bezier(.2,.8,.2,1),
        visibility .75s ease;
}

.hero-slide.actif{
    position:relative;
    opacity:1;
    visibility:visible;
    transform:translateX(0);
    z-index:2;
}

/* CONTENU */

.hero-contenu{
    position:relative;
    z-index:3;
    min-width:0;
}

.hero-etiquette{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:20px;
    padding:8px 15px;
    border-radius:999px;
    background:rgba(255,255,255,.88);
    color:#d94f9b;
    font-size:13px;
    font-weight:800;
    letter-spacing:.04em;
    box-shadow:0 8px 20px rgba(38,59,114,.08);
    animation:apparitionHaut .8s ease both;
}

.hero-contenu h1,
.hero-contenu h2{
    margin:0;
    max-width:720px;
    color:#263b72;
    font-size:clamp(38px,5.7vw,76px);
    line-height:1.04;
    letter-spacing:-.035em;
    overflow-wrap:anywhere;
    animation:apparitionGauche .9s .08s ease both;
}

.hero-contenu h1 span,
.hero-contenu h2 span{
    display:block;
    margin-top:8px;
    background:linear-gradient(135deg,#e56cab,#7f8be8);
    -webkit-background-clip:text;
    background-clip:text;
    color:transparent;
}

.hero-contenu > p{
    max-width:650px;
    margin:26px 0 0;
    color:#555866;
    font-size:clamp(16px,1.5vw,20px);
    line-height:1.75;
    animation:apparitionGauche .9s .18s ease both;
}

/* BOUTONS */

.hero-actions{
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    margin-top:32px;
    animation:apparitionBas .9s .28s ease both;
}

.hero-bouton{
    position:relative;
    isolation:isolate;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:11px;
    min-height:54px;
    padding:14px 22px;
    border-radius:14px;
    overflow:hidden;
    text-decoration:none;
    font-size:15px;
    font-weight:800;
    transition:
        transform .28s ease,
        box-shadow .28s ease,
        color .28s ease;
}

.hero-bouton::before{
    content:"";
    position:absolute;
    inset:0;
    z-index:-1;
    transform:translateX(-102%);
    transition:transform .38s ease;
}

.hero-bouton:hover{
    transform:translateY(-4px);
}

.hero-bouton:hover::before{
    transform:translateX(0);
}

.bouton-livres{
    background:linear-gradient(135deg,#e56cab,#929ef7);
    color:white;
    box-shadow:0 12px 26px rgba(229,108,171,.28);
}

.bouton-livres::before{
    background:linear-gradient(135deg,#929ef7,#e56cab);
}

.bouton-livres:hover{
    box-shadow:0 18px 34px rgba(229,108,171,.38);
}

.bouton-planning{
    background:rgba(255,255,255,.92);
    color:#263b72;
    border:1px solid rgba(38,59,114,.12);
    box-shadow:0 12px 26px rgba(38,59,114,.10);
}

.bouton-planning::before{
    background:#263b72;
}

.bouton-planning:hover{
    color:white;
    box-shadow:0 18px 34px rgba(38,59,114,.20);
}

/* STATISTIQUES */

.hero-statistiques{
    display:flex;
    flex-wrap:wrap;
    gap:30px;
    margin-top:38px;
    animation:apparitionBas .9s .38s ease both;
}

.hero-statistiques div{
    display:flex;
    flex-direction:column;
}

.hero-statistiques strong{
    color:#263b72;
    font-size:25px;
    line-height:1;
}

.hero-statistiques span{
    margin-top:6px;
    color:#7d7f8c;
    font-size:13px;
}

.hero-points{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:34px;
}

.hero-points span{
    padding:8px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.84);
    color:#555866;
    font-size:13px;
    font-weight:700;
    box-shadow:0 5px 14px rgba(38,59,114,.07);
}

/* IMAGE */

.hero-visuel{
    position:relative;
    min-width:0;
    display:flex;
    align-items:center;
    justify-content:center;
    animation:apparitionDroite 1s .12s ease both;
}

.hero-halo{
    position:absolute;
    width:88%;
    aspect-ratio:1;
    border-radius:50%;
    background:radial-gradient(circle,#ffffff 0%,rgba(229,108,171,.22) 42%,transparent 70%);
    filter:blur(5px);
    animation:pulsation 5s ease-in-out infinite;
}

.hero-visuel img{
    position:relative;
    z-index:2;
    display:block;
    width:100%;
    max-width:520px;
    height:clamp(390px,44vw,560px);
    object-fit:cover;
    object-position:center;
    border-radius:28px;
    box-shadow:
        0 30px 65px rgba(38,59,114,.24),
        0 5px 18px rgba(0,0,0,.10);
    transform:rotate(2deg);
    transition:
        transform .55s ease,
        filter .55s ease;
}

.hero-visuel:hover img{
    transform:rotate(0deg) scale(1.025);
    filter:saturate(1.06);
}

.hero-visuel::before{
    content:"";
    position:absolute;
    z-index:1;
    width:78%;
    height:86%;
    border:2px solid rgba(229,108,171,.34);
    border-radius:28px;
    transform:translate(-22px,22px) rotate(-4deg);
}

/* BADGES SUR L’IMAGE */

.badge-image{
    position:absolute;
    z-index:4;
    display:flex;
    align-items:center;
    gap:8px;
    padding:11px 14px;
    border-radius:14px;
    background:rgba(255,255,255,.91);
    color:#263b72;
    font-size:13px;
    font-weight:800;
    box-shadow:0 12px 30px rgba(38,59,114,.18);
    backdrop-filter:blur(14px);
}

.badge-haut{
    top:7%;
    left:-7%;
    animation:flottement 4.5s ease-in-out infinite;
}

.badge-bas{
    right:-8%;
    bottom:10%;
    animation:flottement 4.5s .8s ease-in-out infinite;
}

/* FLÈCHES */

.hero-fleche{
    position:absolute;
    top:50%;
    z-index:8;
    width:48px;
    height:48px;
    border:0;
    border-radius:50%;
    display:grid;
    place-items:center;
    background:rgba(255,255,255,.88);
    color:#263b72;
    font-size:32px;
    cursor:pointer;
    box-shadow:0 10px 26px rgba(38,59,114,.16);
    transform:translateY(-50%);
    transition:
        transform .25s ease,
        background .25s ease,
        color .25s ease;
}

.hero-fleche:hover{
    background:#263b72;
    color:white;
    transform:translateY(-50%) scale(1.08);
}

.hero-precedent{
    left:18px;
}

.hero-suivant{
    right:18px;
}

/* INDICATEURS */

.hero-indicateurs{
    position:absolute;
    z-index:9;
    left:50%;
    bottom:24px;
    display:flex;
    gap:9px;
    transform:translateX(-50%);
}

.indicateur{
    width:10px;
    height:10px;
    padding:0;
    border:0;
    border-radius:999px;
    background:rgba(38,59,114,.25);
    cursor:pointer;
    transition:
        width .3s ease,
        background .3s ease;
}

.indicateur.actif{
    width:34px;
    background:#e56cab;
}

/* PROGRESSION */

.hero-progression{
    position:absolute;
    z-index:10;
    left:0;
    right:0;
    bottom:0;
    height:4px;
    background:rgba(38,59,114,.08);
}

.hero-progression span{
    display:block;
    width:0;
    height:100%;
    background:linear-gradient(90deg,#e56cab,#929ef7);
}

/* ANIMATIONS */

@keyframes apparitionGauche{
    from{
        opacity:0;
        transform:translateX(-35px);
    }
    to{
        opacity:1;
        transform:translateX(0);
    }
}

@keyframes apparitionDroite{
    from{
        opacity:0;
        transform:translateX(45px) scale(.96);
    }
    to{
        opacity:1;
        transform:translateX(0) scale(1);
    }
}

@keyframes apparitionBas{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes apparitionHaut{
    from{
        opacity:0;
        transform:translateY(-18px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes flottement{
    0%,100%{
        transform:translateY(0);
    }
    50%{
        transform:translateY(-10px);
    }
}

@keyframes pulsation{
    0%,100%{
        transform:scale(1);
        opacity:.8;
    }
    50%{
        transform:scale(1.08);
        opacity:1;
    }
}

/* TABLETTE */

@media(max-width:1000px){
    .hero-carousel{
        min-height:700px;
    }

    .hero-slides{
        min-height:700px;
    }

    .hero-slide{
        grid-template-columns:minmax(0,1fr) minmax(300px,.8fr);
        gap:35px;
        padding:48px 44px 70px;
    }

    .hero-visuel img{
        height:450px;
    }

    .badge-haut{
        left:-3%;
    }

    .badge-bas{
        right:-3%;
    }
}

/* MOBILE */

@media(max-width:760px){
    .hero-carousel{
        width:calc(100% - 24px);
        min-height:auto;
        margin:18px auto 36px;
        border-radius:20px;
    }

    .hero-slides{
        min-height:0;
    }

    .hero-slide{
        position:absolute;
        grid-template-columns:1fr;
        gap:30px;
        padding:34px 18px 72px;
        text-align:center;
        transform:translateX(35px);
    }

    .hero-slide.actif{
        position:relative;
    }

    .hero-contenu h1,
    .hero-contenu h2{
        font-size:clamp(34px,10vw,50px);
        margin-inline:auto;
    }

    .hero-contenu > p{
        font-size:15px;
        line-height:1.7;
        margin-inline:auto;
    }

    .hero-etiquette{
        margin-inline:auto;
    }

    .hero-actions{
        flex-direction:column;
        width:100%;
    }

    .hero-bouton{
        width:100%;
    }

    .hero-statistiques{
        justify-content:center;
        gap:22px;
    }

    .hero-points{
        justify-content:center;
    }

    .hero-visuel{
        order:-1;
    }

    .hero-visuel img{
        width:min(100%,420px);
        height:350px;
        border-radius:20px;
        transform:none;
    }

    .hero-visuel::before{
        display:none;
    }

    .badge-image{
        font-size:11px;
        padding:9px 11px;
    }

    .badge-haut{
        top:7%;
        left:2%;
    }

    .badge-bas{
        right:2%;
        bottom:8%;
    }

    .hero-fleche{
        top:auto;
        bottom:17px;
        width:40px;
        height:40px;
        font-size:27px;
        transform:none;
    }

    .hero-fleche:hover{
        transform:scale(1.06);
    }

    .hero-precedent{
        left:16px;
    }

    .hero-suivant{
        right:16px;
    }

    .hero-indicateurs{
        bottom:30px;
    }
}

/* PETIT MOBILE */

@media(max-width:420px){
    .hero-slide{
        padding:28px 14px 70px;
    }

    .hero-visuel img{
        height:290px;
    }

    .hero-contenu h1,
    .hero-contenu h2{
        font-size:31px;
    }

    .hero-statistiques{
        gap:14px;
    }

    .hero-statistiques strong{
        font-size:21px;
    }

    .badge-image{
        display:none;
    }
}

/* RÉDUCTION DES ANIMATIONS */

@media(prefers-reduced-motion:reduce){
    .hero-slide,
    .hero-visuel,
    .hero-contenu *,
    .hero-halo,
    .badge-image,
    .hero-bouton{
        animation:none !important;
        transition:none !important;
    }
}

@keyframes progressionHero{
    from{
        width:0;
    }

    to{
        width:100%;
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
            id="boutonMenuAccueil"
            aria-expanded="false"
            aria-controls="menuAccueil"
        >
            ☰ Menu
        </button>

        <nav class="menu-accueil" id="menuAccueil">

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

    <section class="hero-carousel" aria-label="Présentation de la Bibliothèque Roulante">

            <div class="hero-slides" id="heroSlides">

                {{-- DIAPOSITIVE 1 --}}
                <article class="hero-slide actif">

                    <div class="hero-contenu">
                        <span class="hero-etiquette">
                            📚 Bibliothèque Roulante
                        </span>

                        <h1>
                            La lecture partout 
                            <span> et pour tous ! </span>
                        </h1>

                        <p>
                            Découvrez un espace de lecture, de culture et de rencontres
                            au cœur de la périphérie de Douala.
                        </p>

                        <div class="hero-actions">
                            <a href="/livres" class="hero-bouton bouton-livres">
                                <span>Découvrir les livres</span>
                                <strong>→</strong>
                            </a>

                            <a href="/planning" class="hero-bouton bouton-planning">
                                <span>Voir le planning</span>
                                <strong>📅</strong>
                            </a>
                        </div>

                        <div class="hero-statistiques">
                            <div>
                                <strong>+350</strong>
                                <span>Documents</span>
                            </div>

                            <div>
                                <strong>6</strong>
                                <span>Catégories</span>
                            </div>

                            <div>
                                <strong>100%</strong>
                                <span>Accessible</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-visuel">
                        <div class="hero-halo"></div>

                        <img
                            src="{{ asset('images/banniere2.jpeg') }}"
                            alt="Bibliothèque Roulante et espace de lecture"
                        >

                        <div class="badge-image badge-haut">
                            <span>✨</span>
                            Lecture et découverte
                        </div>

                        <div class="badge-image badge-bas">
                            <span>📖</span>
                            Plus de 350 ouvrages
                        </div>
                    </div>

                </article>

                {{-- DIAPOSITIVE 2 --}}
                <article class="hero-slide">

                    <div class="hero-contenu">
                        <span class="hero-etiquette">
                            🌍 Culture et proximité
                        </span>

                        <h2>
                            Une bibliothèque qui
                            <span>vient à votre rencontre.</span>
                        </h2>

                        <p>
                            Nous rapprochons les livres, les arts et le savoir des jeunes,
                            des familles et des communautés éloignées des grands espaces culturels.
                        </p>

                        <div class="hero-actions">
                            <a href="/livres" class="hero-bouton bouton-livres">
                                <span>Voir le catalogue</span>
                                <strong>→</strong>
                            </a>

                            <a href="/planning" class="hero-bouton bouton-planning">
                                <span>Voir le planning</span>
                                <strong>🗓️</strong>
                            </a>
                        </div>

                        <div class="hero-points">
                            <span>✓ Romans et poésie</span>
                            <span>✓ Jeunesse et BD</span>
                            <span>✓ Sciences et culture</span>
                        </div>
                    </div>

                    <div class="hero-visuel">
                        <div class="hero-halo"></div>

                        <img
                            src="{{ asset('images/essaie1.jpeg') }}"
                            alt="Jeunes lecteurs de la Bibliothèque Roulante"
                        >

                        <div class="badge-image badge-haut">
                            <span>🤝</span>
                            Proximité communautaire
                        </div>

                        <div class="badge-image badge-bas">
                            <span>🎓</span>
                            Éveil et formation
                        </div>
                    </div>

                </article>

                {{-- DIAPOSITIVE 3 --}}
                <article class="hero-slide">

                    <div class="hero-contenu">
                        <span class="hero-etiquette">
                            💫 Lire, apprendre, partager
                        </span>

                        <h2>
                            Bien plus qu’une bibliothèque,
                            <span>un espace de vie.</span>
                        </h2>

                        <p>
                            Formations, échanges, découverte artistique et moments de lecture
                            composent une expérience enrichissante pour tous les publics.
                        </p>

                        <div class="hero-actions">
                            <a href="/livres" class="hero-bouton bouton-livres">
                                <span>Explorer les livres</span>
                                <strong>→</strong>
                            </a>

                            <a href="/carte" class="hero-bouton bouton-planning">
                                <span>Voir la localisation</span>
                                <strong> 📍</strong>
                            </a>
                        </div>

                        <div class="hero-points">
                            <span>✓ Rencontres culturelles</span>
                            <span>✓ Activités éducatives</span>
                            <span>✓ Lecture pour tous</span>
                        </div>
                    </div>

                    <div class="hero-visuel">
                        <div class="hero-halo"></div>

                        <img
                            src="{{ asset('images/bann3.jpeg') }}"
                            alt="Activités culturelles de la Bibliothèque Roulante"
                        >

                        <div class="badge-image badge-haut">
                            <span>🎨</span>
                            Arts et créativité
                        </div>

                        <div class="badge-image badge-bas">
                            <span>❤️</span>
                            Partage et transmission
                        </div>
                    </div>

                </article>

            </div>

            {{-- COMMANDES --}}
            <button
                type="button"
                class="hero-fleche hero-precedent"
                id="heroPrecedent"
                aria-label="Diapositive précédente"
            >
                ‹
            </button>

            <button
                type="button"
                class="hero-fleche hero-suivant"
                id="heroSuivant"
                aria-label="Diapositive suivante"
            >
                ›
            </button>

            {{-- INDICATEURS --}}
            <div class="hero-indicateurs" id="heroIndicateurs">
                <button class="indicateur actif" data-slide="0" aria-label="Afficher la diapositive 1"></button>
                <button class="indicateur" data-slide="1" aria-label="Afficher la diapositive 2"></button>
                <button class="indicateur" data-slide="2" aria-label="Afficher la diapositive 3"></button>
            </div>

            {{-- BARRE DE PROGRESSION --}}
            <div class="hero-progression">
                <span id="heroProgression"></span>
            </div>

    </section>

    <section class="section-livres">
        <h1 style="text-align:center;margin-bottom:30px;">
            📚 Notre Catalogue
        </h1>

        <div class="liste-livres">
            @foreach($livres as $livre)
                <div class="carte-livre">

                    <div class="zone-image-livre">
                    <span class="badge-livre {{ $livre->disponibilite === 'Disponible' ? 'badge-disponible' : 'badge-indisponible' }}">
                            {{ $livre->disponibilite }}
                        </span>

                        <img
                            src="{{ asset('images/' . $livre->image) }}"
                            alt="{{ $livre->titre }}"
                            loading="lazy"
                        >
                    </div>

                    <div class="contenu-carte-livre">

                        <h3>{{ $livre->titre }}</h3>

                        <p class="auteur-livre">
                            Par {{ $livre->auteur }}
                        </p>

                        <p class="extrait-description">
                            {{ \Illuminate\Support\Str::limit($livre->description, 115, '...') }}
                        </p>

                        <div class="bas-carte-livre">
                            <a
                                href="{{ route('livres.show', $livre->id) }}"
                                class="bouton-description"
                            >
                                Voir le livre
                                <span>→</span>
                            </a>
                        </div>

                    </div>

                </div>
            @endforeach

            
        </div >

        <a href="/livres" class="bouton">Voir tous les livres ›</a>

    </section>

    <section class="a-propos">

        <div class="contenu-a-propos">

            <h2>À propos de la Bibliothèque Roulante</h2>

            <p>

                La Bibliothèque Roulante de Lorena Nolwen est un espace de lecture aménagé au quartier Songa-Boko, avec pour mission de faciliter l'accès et l'initiation à la littérature et la culture chez des jeunes vivant en périphérie de la ville de Douala. <br>

                C'est le premier et principal projet porté par LEKEUFACK KAMAHA Lorena Nolwen, Miss Littérature Cameroun 2024-2026 et Miss Littérature Afrique 2025-2027.🍃 ✨📚
                

            </p>

            <a href="/propos" class="bouton">En savoir plus ›</a>

        </div>

        <div class="image-a-propos">
            <img src ="{{asset('images/img1.jpeg')}}" alt ="livre"  style="
                WIDTH: 357PX;
                position: relative;
                padding: 10px 33px;"
            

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

        © 2026 Bibliothèque Roulante - Tous droits réservés, Developpé par wscale.

    </footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boutonMenu = document.getElementById('boutonMenuAccueil');
    const menu = document.getElementById('menuAccueil');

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

    window.addEventListener('resize', function () {
        if (window.innerWidth > 850) {
            menu.classList.remove('ouvert');
            boutonMenu.setAttribute('aria-expanded', 'false');
            boutonMenu.textContent = '☰ Menu';
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const slides = document.querySelectorAll('.hero-slide');
    const indicateurs = document.querySelectorAll('.indicateur');
    const boutonPrecedent = document.getElementById('heroPrecedent');
    const boutonSuivant = document.getElementById('heroSuivant');
    const progression = document.getElementById('heroProgression');
    const carousel = document.querySelector('.hero-carousel');

    if (!slides.length || !carousel) {
        return;
    }

    let indexActuel = 0;
    let minuterie = null;
    let progressionAnimation = null;

    const duree = 6500;

    function afficherSlide(index) {
        slides.forEach(function (slide, i) {
            slide.classList.toggle('actif', i === index);
        });

        indicateurs.forEach(function (indicateur, i) {
            indicateur.classList.toggle('actif', i === index);
        });

        indexActuel = index;

        relancerProgression();
    }

    function slideSuivante() {
        const prochainIndex = (indexActuel + 1) % slides.length;
        afficherSlide(prochainIndex);
    }

    function slidePrecedente() {
        const prochainIndex =
            (indexActuel - 1 + slides.length) % slides.length;

        afficherSlide(prochainIndex);
    }

    function demarrerLectureAutomatique() {
        arreterLectureAutomatique();

        minuterie = setInterval(function () {
            slideSuivante();
        }, duree);
    }

    function arreterLectureAutomatique() {
        if (minuterie) {
            clearInterval(minuterie);
        }
    }

    function relancerProgression() {
        if (!progression) {
            return;
        }

        progression.style.animation = 'none';
        progression.offsetHeight;

        progression.style.animation =
            'progressionHero ' + duree + 'ms linear forwards';
    }

    boutonSuivant?.addEventListener('click', function () {
        slideSuivante();
        demarrerLectureAutomatique();
    });

    boutonPrecedent?.addEventListener('click', function () {
        slidePrecedente();
        demarrerLectureAutomatique();
    });

    indicateurs.forEach(function (indicateur) {
        indicateur.addEventListener('click', function () {
            const index = Number(indicateur.dataset.slide);

            afficherSlide(index);
            demarrerLectureAutomatique();
        });
    });

    carousel.addEventListener('mouseenter', function () {
        arreterLectureAutomatique();

        if (progression) {
            progression.style.animationPlayState = 'paused';
        }
    });

    carousel.addEventListener('mouseleave', function () {
        demarrerLectureAutomatique();

        if (progression) {
            progression.style.animationPlayState = 'running';
        }
    });

    let debutTouch = 0;

    carousel.addEventListener('touchstart', function (event) {
        debutTouch = event.changedTouches[0].clientX;
    }, { passive: true });

    carousel.addEventListener('touchend', function (event) {
        const finTouch = event.changedTouches[0].clientX;
        const distance = debutTouch - finTouch;

        if (Math.abs(distance) < 50) {
            return;
        }

        if (distance > 0) {
            slideSuivante();
        } else {
            slidePrecedente();
        }

        demarrerLectureAutomatique();
    }, { passive: true });

    afficherSlide(0);
    demarrerLectureAutomatique();
});
</script>
</body>

</html>