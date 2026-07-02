<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrateur;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

  public function authenticate(Request $request)
    {
        $admin = Administrateur::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin_connecte' => true]);

            return redirect('/admin');
        }

        return back()->with('erreur', 'Email ou mot de passe incorrect.');
    }

    public function logout()
    {
        session()->forget('admin_connecte');

        return redirect('/admin/login');
    }
}