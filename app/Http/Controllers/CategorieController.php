<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        $categories = Categorie::with('produits')->orderBy('id')->get();

        return view('categories.index', compact('categories'));
    }
}
