<?php

namespace App\Http\Controllers;

use App\Models\Horaire;

class PlanningController extends Controller
{
    public function index()
    {
        $horaires = Horaire::all();

        return view('planning', compact('horaires'));
    }
}