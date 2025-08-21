<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class PanierController extends Controller
{
    // Affiche le panier
    public function index()
    {
        $cart = session()->get('cart', []);

        // Calcul du total (prix * quantité)
        $total = collect($cart)->sum(function ($item) {
            return $item['prix'] * $item['quantite'];
        });

        return view('panier', compact('cart', 'total'));
    }

    // Ajoute un plat au panier
    public function add(Menu $menu)
    {
        $cart = session()->get('cart', []);

        // Vérifie si le plat est déjà dans le panier
        $key = array_search($menu->id, array_column($cart, 'id'));

        if ($key !== false) {
            $cart[$key]['quantite'] += 1;
        } else {
            $cart[] = [
                'id' => $menu->id,
                'titre' => $menu->titre,
                'prix' => $menu->prix,
                'quantite' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', "{$menu->titre} a été ajouté au panier !");
    }

    // Supprime un plat du panier
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        foreach ($cart as $key => $item) {
            if ($item['id'] == $id) {
                unset($cart[$key]);
            }
        }

        // Réindexation pour éviter les "trous"
        $cart = array_values($cart);

        session()->put('cart', $cart);

        return redirect()->back()->with('success', "Le plat a été retiré du panier !");
    }

    // Vide tout le panier
    public function clear()
    {
        session()->forget('cart');

        return redirect()->back()->with('success', "Le panier a été vidé !");
    }
}
