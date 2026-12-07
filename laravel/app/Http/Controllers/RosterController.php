<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class RosterController extends controller
{
    public function index()
    {
        return view('roster');
        
    }
}