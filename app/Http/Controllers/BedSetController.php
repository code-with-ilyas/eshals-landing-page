<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Contracts\View\View;

class BedSetController extends Controller
{
    public function index(): View
    {
        return view('bedset.index', [
            'products' => Catalog::products('bed-sets'),
        ]);
    }
}
