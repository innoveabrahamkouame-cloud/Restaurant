<?php
namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();

        // Récupère le panier depuis la session
        $cart = session()->get('cart', []);
        $cartCount = collect($cart)->sum('quantite'); // total des articles

        return view('menu', compact('menus', 'cartCount'));
    }
}
