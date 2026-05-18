<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Manajemen Asset',
            'items' => ['Laptop', 'Printer', 'Monitor', 'Keyboard', 'Mouse']
        ];
        
        return view('asset.index', $data);
    }
}