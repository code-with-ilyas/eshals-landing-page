<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Contracts\View\View;

class pursesController extends Controller
{
    public function index(): View
    {
        return view('purses.index', [
            'products' => Catalog::products('purses'),
        ]);
    }
}
