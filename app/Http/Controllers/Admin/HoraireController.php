<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Horaire;
use Illuminate\Http\Request;

class HoraireController extends Controller
{
    public function index()
    {
        $horaires = Horaire::all();

        return view('admin.horaires.index', compact('horaires'));
    }

    public function update(Request $request, Horaire $horaire)
    {
        $horaire->update([
            'jour' => $request->jour,
            'heure_ouverture' => $request->heure_ouverture,
            'heure_fermeture' => $request->heure_fermeture,
            'statut' => $request->statut,
        ]);

        return redirect()->back()-> with ('success', 'Horaires enregistrés avec succés☑️');
    }
}