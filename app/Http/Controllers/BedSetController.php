<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BedSetController extends Controller
{
      public function index()
    {
        return view ('bedset.index');
    }
};
