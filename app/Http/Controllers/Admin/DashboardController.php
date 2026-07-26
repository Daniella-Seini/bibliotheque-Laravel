<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use App\Models\Emprunt;

class DashboardController extends Controller
{
    public function index()
    {
        $nombreLivres = Livre::count();

        $livresDisponibles = Livre::where('disponibilite', 'Disponible')->count();

        $livresIndisponibles = Livre::where('disponibilite', 'Indisponible')->count();

        $derniersLivres = Livre::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'nombreLivres',
            'livresDisponibles',
            'livresIndisponibles',
            'derniersLivres'
        ));
    }
    public function livresDisponibles()
    {
        $livres = Livre::where('disponibilite', 'Disponible')
            ->orderBy('titre', 'asc')
            ->get();

        return view('admin.livres.disponibles', compact('livres'));
    }

    public function livresIndisponibles()
    {
        $emprunts = Emprunt::with('livre')
            ->where('retourne', false)
            ->latest('date_emprunt')
            ->get();

        return view('admin.livres.indisponibles', compact('emprunts'));
    }
}