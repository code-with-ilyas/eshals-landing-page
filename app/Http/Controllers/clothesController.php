<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class clothesController extends Controller
{
    public function index()
    {
        return view ('clothes.index');
    }
};
