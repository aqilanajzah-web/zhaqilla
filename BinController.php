<?php

namespace App\Http\Controllers; // Pastikan baris ini benar

use App\Models\Bin;
use Illuminate\Http\Request;

class BinController extends Controller
{
    public function index()
    {
        $bins = Bin::all();
        return view('dashboard', compact('bins'));
    }
}