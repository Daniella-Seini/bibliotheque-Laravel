@extends('layouts.app')

@section('contenu')

<h1 class="titre-page">📞 Contact</h1>

<section class="bloc-contact">

    <div class="carte-contact">
        <h2>Nous contacter</h2>

        <p>
            Pour toute information sur les livres, les horaires ou l’accès à la bibliothèque,
            vous pouvez nous écrire directement sur WhatsApp ou nous retrouver sur Facebook.
        </p>

        <div class="infos-contact">
            <p><strong>📍 Adresse :</strong> Tradex Borne 10, Village, Douala</p>
            <p><strong>💬 WhatsApp :</strong> +237 6 XX XX XX XX</p>
            <p><strong>📘 Facebook :</strong> Bibliothèque Roulante</p>
        </div>

        <div class="boutons-contact">
            <a class="bouton-whatsapp" href="https://wa.me/237696209409" target="_blank">
                Écrire sur WhatsApp
            </a>

            <a class="bouton-facebook" href="https://web.facebook.com/people/La-Biblioth%C3%A8que-Roulante-de-Lorena-Nolwen/61580354432915/" target="_blank">
                Nous retrouver sur Facebook
            </a>
        </div>
    </div>
    

</section>

<style>
.titre-page{
    text-align:center;
    margin-bottom:30px;
}

.bloc-contact{
    display:grid;
    gap:30px;
}

.carte-contact,
.carte-message{
    justify-self: anchor-center;
    justify-content: center;
    width: 60%;
    background:white;
    padding: 19px;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.carte-contact h2,
.carte-message h2{
    color:#263b72;
    margin-bottom:15px;
}

.carte-contact p{
    line-height:1.7;
    margin-bottom:15px;
}

.infos-contact{
    margin:20px 0;
    background:#fdebf6;
    padding:18px;
    border-radius:12px;
}

.boutons-contact{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.bouton-whatsapp,
.bouton-facebook{
    display:inline-block;
    text-align:center;
    text-decoration:none;
    color:white;
    padding:13px 18px;
    border-radius:10px;
    font-weight:600;
}

.bouton-whatsapp{
    background:#25D366;
}

.bouton-facebook{
    background:#1877F2;
}

form{
    display:flex;
    flex-direction:column;
    gap:15px;
}

form input,
form textarea{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    font-size:15px;
}

form textarea{
    height:130px;
    resize:none;
}

form button{
    border:none;
    background:#e56cab;
    color:white;
    padding:14px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

@media(max-width:900px){
    .bloc-contact{
        grid-template-columns:1fr;
    }
}
</style>

@endsection