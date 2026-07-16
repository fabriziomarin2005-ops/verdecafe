<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::with('category')->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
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
