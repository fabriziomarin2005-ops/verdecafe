<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        // Traemos solo los productos activos y cargamos su categoría
        $products = Product::with('category')
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }
}
