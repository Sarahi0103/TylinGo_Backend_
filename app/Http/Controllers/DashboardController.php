<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personaje;
use App\Models\Moneda;
use App\Models\Skin;
use App\Models\Avatar;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtener productos recientes de todos los tipos usando query builder
        $productosRecientes = DB::table('productos')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('productosRecientes'));
    }
}
