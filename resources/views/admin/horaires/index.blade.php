
@extends('admin.layouts.app')

@section('contenu')

<<h1 class="titre-page">📅 Gestion du planning</h1>
@if (session('success'))
    <div class = "message-success">
        {{session ('success')}}
    </div>
@endif
<div class="grille-horaires">

@foreach($horaires as $horaire)

<form class="carte-horaire" action="{{ route('admin.horaires.update', $horaire->id) }}" method="POST">
    @csrf
    @method('PUT')

    <h2>{{ $horaire->jour }}</h2>

    <label>Statut</label>
    <select name="statut">
        <option value="ouvert" {{ $horaire->statut == 'ouvert' ? 'selected' : '' }}>🟢 Ouvert</option>
        <option value="fermé" {{ $horaire->statut == 'fermé' ? 'selected' : '' }}>🔴 Fermé</option>
    </select>

    <label>Heure d’ouverture</label>
    <input type="time" name="heure_ouverture" value="{{ $horaire->heure_ouverture }}">

    <label>Heure de fermeture</label>
    <input type="time" name="heure_fermeture" value="{{ $horaire->heure_fermeture }}">

    <input type="hidden" name="jour" value="{{ $horaire->jour }}">

    <button type="submit">Enregistrer</button>
</form>

@endforeach

</div>

<style>
.titre-page{
    text-align:center;
    margin-bottom:30px;
    color:#263b72;
}

.grille-horaires{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.carte-horaire{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    gap:12px;
}

.carte-horaire h2{
    text-align:center;
    color:#e56cab;
    margin-bottom:10px;
}

.carte-horaire label{
    font-weight:bold;
    color:#263b72;
}

.carte-horaire input,
.carte-horaire select{
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
}
.message-success{
    background: #d1e7dd;
    color: #0f5132;
    padding: 14px 18px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    margin-bottom: 20px;
}
.carte-horaire button{
    margin-top:10px;
    background:#e56cab;
    color:white;
    border:none;
    padding:13px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}
</style>

@endsection