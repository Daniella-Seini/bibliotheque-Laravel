<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;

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
}