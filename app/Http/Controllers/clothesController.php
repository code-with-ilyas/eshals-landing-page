<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Contracts\View\View;

class clothesController extends Controller
{
    public function index(): View
    {
        return view('clothes.index', [
            'women' => Catalog::products('women'),
            'men' => Catalog::products('men'),
            'girls' => Catalog::products('girls'),
        ]);
    }
}
