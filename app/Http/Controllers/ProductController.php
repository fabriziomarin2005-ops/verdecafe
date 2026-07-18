<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Illuminate\Support\Str;
use Inertia\Inertia;
class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);

        $productos = $query->latest()->get();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
            'productos' => $productos,
            'filtros' => $request->only(['categoria', 'luz', 'dificultad']),
        ]);
    }
    private function buildFilterQuery(Request $request)
    {
        $query = Product::with('category');
//dd($request);
        if ($request->filled('categoria')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('name', $request->categoria);
            });
        }

        if ($request->filled('luz')) {
            $query->where('sunlight_requirement', $request->luz);
        }

        if ($request->filled('dificultad')) {
            $query->where('difficulty_level', $request->dificultad);
        }

        return $query;
    }
    public function store(StoreProductRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['name']);
        if (empty($validated['sku'])) {
            $validated['sku'] = 'VC-' . strtoupper(Str::random(6));
        }

        // Guardar imagen en public/storage/productos
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('productos', 'public');
            $validated['image_path'] = '/storage/' . $path;
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Planta agregada al inventario con éxito',
            'data' => $product
        ], 201);
    }

    // Función exclusiva para renderizar la vista pública del cliente
    public function showPublic($slug)
    {
        $producto = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return Inertia::render('ProductDetail', [
            'producto' => $producto
        ]);
    }

    // Función original para el panel de administración
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $product->load('category')
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['name']);

        // Si viene un archivo de imagen nuevo, se guarda y actualiza la ruta
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('productos', 'public');
            $validated['image_path'] = '/storage/' . $path;
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado con éxito',
            'data' => $product
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado correctamente'
        ]);
    }
}
