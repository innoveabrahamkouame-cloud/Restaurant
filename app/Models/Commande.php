<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'menu_id',          // 
        'nom',
        'adresse_livraison',
        'email',
        'telephone',
        'payment_method',
        'montant',
        'cart_data',        // contient le panier complet
    ];

    protected $casts = [
        'cart_data' => 'array', // auto-décode JSON en array
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
