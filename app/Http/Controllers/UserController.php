<?php
namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller {
    public function index() {
        $users = User::all();
        return view('admin.utilisateurs', compact('users'));
    }

    public function destroy($id) {
        User::destroy($id);
        return back()->with('success', 'Utilisateur supprimé.');
    }
}
