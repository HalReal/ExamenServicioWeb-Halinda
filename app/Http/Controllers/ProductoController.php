<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    // GET /api/productos
    public function index(): JsonResponse
    {
        $productos = Producto::all();
        return response()->json($productos);
    }
}
