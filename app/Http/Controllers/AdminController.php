<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;  // import du modèle Commande
use App\Models\User;     // import du modèle User

class AdminController extends Controller
{
    public function dashboard()
    {
        $commandes = Commande::all();
        $utilisateurs = User::all();
        return view('admin.dashboard', compact('commandes', 'utilisateurs'));
    }
}
