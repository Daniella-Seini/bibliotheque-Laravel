<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::all();
        return view('admin.livres.index', compact('livres'));
    }

    public function create()
    {
        return view('admin.livres.create');
    }

   public function store(Request $request)
    {
        $image = $request->file('image');

        $nomImage = time().'_'.$image->getClientOriginalName();

        $image->move(public_path('images'), $nomImage);

        Livre::create([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'image' => $nomImage,
            'description' => $request->description,
            'disponibilite' => $request->disponibilite,
        ]);

        return redirect()->route('admin.livres.index') -> with('success', 'Livre ajouté avec succes ☑️');
    }

    public function edit(Livre $livre)
    {
        return view('admin.livres.edit', compact('livre'));
    }

    public function update(Request $request, Livre $livre)
    {
        $nomImage = $livre->image;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $nomImage = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images'), $nomImage);
        }

        $livre->update([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'image' => $nomImage,
            'description' => $request->description,
            'disponibilite' => $request->disponibilite,
        ]);

        return redirect()->route('admin.livres.index')  -> with('success', 'Livre modifié avec succes ☑️');;
    }

    public function destroy(Livre $livre)
    {
        $livre->delete();

        return redirect()->route('admin.livres.index')  -> with('success', 'Livre supprimé avec succes ☑️');;
    }
}