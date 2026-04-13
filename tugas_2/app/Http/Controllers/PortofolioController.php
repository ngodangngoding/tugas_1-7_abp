<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('portfolio');
    }

    public function contact()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'me.dafamaulana@gmail.com'
        ]);
    }
}
