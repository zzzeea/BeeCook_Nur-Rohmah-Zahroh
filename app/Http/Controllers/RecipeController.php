<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RecipeController extends Controller
{
    public function index(Request $request)
{
    $categoryId = $request->category_id;
    $page = $request->page ?? 1;

    $responseMenus = Http::get('https://frontend-api.gbeeglow.id/menu', [
        'page' => $page,
        'limit' => 9,
        'category_id' => $categoryId,
    ]);

    $menus = $responseMenus->json();

    $responseCategories = Http::get('https://frontend-api.gbeeglow.id/category');

    $categories = $responseCategories->json();

    return view('recipes', compact(
        'menus',
        'categories',
        'categoryId',
        'page'
    ));
}

public function show($slug)
{
    $response = Http::get(
        "https://frontend-api.gbeeglow.id/menu/detail/$slug"
    );

    $menu = $response->json();

    return view('recipe-detail', compact('menu'));
}
}