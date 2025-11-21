<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pursesController extends Controller
{
     public function index()
    {
        return view ('purses.index');
    }
};
