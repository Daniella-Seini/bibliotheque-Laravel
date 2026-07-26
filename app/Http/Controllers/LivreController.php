<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $recherche = $request->recherche;

        $livres = Livre::when($recherche, function ($query, $recherche) {
            return $query->where('titre', 'like', '%' . $recherche . '%')
                        ->orWhere('auteur', 'like', '%' . $recherche . '%');
        })->latest()->get();
        

        return view('livres', compact('livres', 'recherche'));
    }

    public function show(Livre $livre)
    {
        return view('description', compact('livre'));
    }
}