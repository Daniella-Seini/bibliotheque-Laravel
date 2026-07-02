@extends('admin.layouts.app')

@section('contenu')


<h1 class="titre-page">✏️ Modifier le livre</h1>
@if (session('success'))
    <div class = "message-success">
        {{session ('success')}}
    </div>
@endif

<form class="formulaire-admin" action="{{ route('admin.livres.update', $livre->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Titre du livre</label>
    <input type="text" name="titre" value="{{ $livre->titre }}" required>

    <label>Auteur</label>
    <input type="text" name="auteur" value="{{ $livre->auteur }}">

    <label>Image actuelle</label>
    @if($livre->image)
        <img class="apercu-image" src="{{ asset('images/' . $livre->image) }}" alt="{{ $livre->titre }}">
    @else
        <p>Aucune image</p>
    @endif

    <label>Changer l’image</label>
    <input type="file" name="image" accept="image/*">

    <label>Description</label>
    <textarea name="description" required>{{ $livre->description }}</textarea>

    <label>Disponibilité</label>
    <select name="disponibilite">
        <option value="Disponible" {{ $livre->disponibilite == 'Disponible' ? 'selected' : '' }}>Disponible</option>
        <option value="Indisponible" {{ $livre->disponibilite == 'Indisponible' ? 'selected' : '' }}>Indisponible</option>
    </select>

    <button type="submit">Enregistrer les modifications</button>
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

.apercu-image{
    width:160px;
    height:200px;
    object-fit:cover;
    border-radius:12px;
}
</style>

@endsection