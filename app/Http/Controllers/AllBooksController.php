<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AllBooksController extends Controller
{
    public function allbook()
    {
        
        return view('allbook'); 
    }
}
