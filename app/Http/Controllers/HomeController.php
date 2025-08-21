<?php

namespace App\Http\Controllers;


    use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home'); // tu peux remplacer 'home' par une autre vue si besoin
    }
}


