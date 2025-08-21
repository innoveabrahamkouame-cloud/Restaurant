<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();

            // Relation avec l'utilisateur
           $table->foreignId('user_id')->constrained()->onDelete('cascade');


            // Relation avec le menu
            $table->foreignId('menu_id')->constrained('menus');

            $table->integer('quantite')->default(1);
            $table->decimal('prix', 10, 2);

            // Infos supplémentaires pour ton formulaire de confirmation
            $table->string('nom')->nullable();
            $table->string('adresse_livraison')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('payment_method')->nullable();
            $table->decimal('montant', 10, 2)->nullable();
            $table->json('cart_data')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};

