<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'required|string|max:20',
            'date' => 'required|date',
            'heure' => 'required',
            'personnes' => 'required|integer|min:1',
            'message' => 'nullable|string',
        ]);

        Reservation::create($validated);

        return redirect('/')->with('success', 'Votre réservation a bien été prise en compte.');
    }
}
