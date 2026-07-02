
@extends('admin.layouts.app')

@section('contenu')
<h1 class="titre-page">➕ Ajouter un livre</h1>
@if (session('success'))
    <div class = "message-success">
        {{session ('success')}}
    </div>
@endif

<form class="formulaire-admin" action="{{ route('admin.livres.store') }}" method="POST" enctype = "multipart/form-data">
    @csrf

    <label>Titre du livre</label>
    <input type="text" name="titre" required>

    <label>Auteur</label>
    <input type="text" name="auteur">

    <label>Image du Livre </label>
    <input type="file" name="image" accept ="image/*" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <label>Disponibilité</label>
    <select name="disponibilite">
        <option value="Disponible">Disponible</option>
        <option value="Indisponible">Indisponible</option>
    </select>

    <button type="submit">Enregistrer le livre</button>
</form>

<style>
.titre-page{
    text-align:center;
    margin-bottom:30px;
}

.formulaire-admin{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    gap:15px;
}

.formulaire-admin label{
    font-weight:bold;
    color:#263b72;
}

.formulaire-admin input,
.formulaire-admin textarea,
.formulaire-admin select{
    padding:13px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:15px;
}

.formulaire-admin textarea{
    height:160px;
    resize:none;
}

.formulaire-admin button{
    background:#e56cab;
    color:white;
    border:none;
    padding:14px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}
</style>

@endsection