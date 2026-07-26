<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{
   public function index()
    {
        $livres = Livre::all();
        $emprunts = Emprunt::with('livre')->latest()->get();

        return view('admin.emprunts.index', compact('livres', 'emprunts'));
    }

    public function create()
    {
        $livres = Livre::where('disponibilite', 'Disponible')->get();

        return view('admin.emprunts.create', compact('livres'));
    }

    public function store(Request $request)
    {
        Emprunt::create([
            'livre_id' => $request->livre_id,
            'nom_personne' => $request->nom_personne,
            'date_emprunt' => $request->date_emprunt,
            'date_retour' => $request->date_retour,
            'retourne' => false,
        ]);

        $livre = Livre::find($request->livre_id);
        $livre->update([
            'disponibilite' => 'Indisponible',
        ]);

        return redirect()->route('admin.emprunts.index')
            ->with('success', 'Emprunt enregistré avec succès.');
    }

    public function retour(Emprunt $emprunt)
    {
        $emprunt->update([
            'retourne' => true,
        ]);

        $emprunt->livre->update([
            'disponibilite' => 'Disponible',
        ]);

        return redirect()->route('admin.emprunts.index')
            ->with('success', 'Livre marqué comme retourné.');
    }
}
