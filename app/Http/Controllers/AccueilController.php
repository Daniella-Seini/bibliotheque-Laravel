<?php

namespace App\Http\Controllers;

use App\Models\Livre;

class AccueilController extends Controller
{
     public function index()
    {
        $livres = Livre::latest()->take(4)->get();

        return view('accueil', compact('livres'));
    }
}
