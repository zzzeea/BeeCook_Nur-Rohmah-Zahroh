<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $response = Http::get('https://frontend-api.gbeeglow.id/category');

        $categories = $response->json();

        return view('home', compact('categories'));
    }
}