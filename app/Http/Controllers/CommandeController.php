<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    /**
     * Affiche le formulaire de commande
     */
    public function create()
    {
        $menus = Menu::all();
        return view('panier', compact('menus'));
    }

    /**
     * Enregistre une commande rapide (sélection d’un seul menu)
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'adresse_livraison' => 'required|string|max:255',
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        $commande = Commande::create([
            'user_id' => Auth::id(),
            'menu_id' => $menu->id,
            'adresse_livraison' => $request->adresse_livraison,
            'nom' => Auth::user()->name ?? 'Client',
            'email' => Auth::user()->email ?? null,
            'telephone' => null,
            'payment_method' => 'non_specifie',
            'montant' => $menu->prix,
            'cart_data' => json_encode([[
                'id' => $menu->id,
                'titre' => $menu->titre,
                'prix' => $menu->prix,
                'quantite' => 1,
            ]]),
        ]);

        return redirect()->route('commande.show', $commande);
    }

    /**
     * Affiche la page de confirmation avec le panier
     */
    public function confirmation()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        return view('commande.confirmation', compact('cart', 'total'));
    }

    /**
     * Enregistre la commande depuis la page de confirmation (panier complet)
     */
    public function validationCommande(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'payment' => 'required|string',
            'cart_data' => 'required|json',
        ]);

        $cart = json_decode($request->cart_data, true);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        $commande = Commande::create([
            'user_id' => Auth::id(),
            'nom' => $request->name,
            'adresse_livraison' => $request->address,
            'email' => $request->email,
            'telephone' => $request->phone,
            'payment_method' => $request->payment,
            'montant' => $total,
            'cart_data' => $request->cart_data,
        ]);

        session()->forget('cart');

        return redirect()->route('commande.show', $commande)
                         ->with('success', 'Commande validée !');
    }

    /**
     * Affiche la page de validation d’une commande
     */
    public function validation(Commande $commande)
    {
        return view('commande.validation', compact('commande'));
    }
}
