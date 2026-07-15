<?php

namespace App\Http\Controllers;

use App\Models\Restock;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestockController extends Controller
{
    public function store(Request $request)
    {
        //  Validacion que nos manden la info de la compra y al menos un producto
        $request->validate([
            'reference_code' => 'nullable|string|max:255',
            'supplier'       => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
            'items'          => 'required|array|min:1', // El "carrito" de plantas
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_cost'  => 'required|numeric|min:0',
        ]);

        try {
            // Inicia  la Transacción: O se guarda todo, o nada.
            DB::transaction(function () use ($request) {

                // se calcula  el costo total del viaje sumando los subtotales de cada planta
                $totalCost = collect($request->items)->sum(function ($item) {
                    return $item['quantity'] * $item['unit_cost'];
                });

                //  Guarda la CABECERA (La nota de compra)
                $restock = Restock::create([
                    'reference_code' => $request->reference_code,
                    'supplier'       => $request->supplier,
                    'notes'          => $request->notes,
                    'total_cost'     => $totalCost,
                ]);

                //  Guarda el DETALLE iterando sobre el arreglo de items
                foreach ($request->items as $item) {
                    $subtotal = $item['quantity'] * $item['unit_cost'];

                    $restock->inventoryMovements()->create([
                        'product_id' => $item['product_id'],
                        'quantity'   => $item['quantity'],
                        'unit_cost'  => $item['unit_cost'],
                        'total_cost' => $subtotal,
                        'type'       => 'in', // Es una entrada de stock
                    ]);

                    // Actualiza el Stock real en la tabla de Productos
                    $product = Product::find($item['product_id']);
                    $product->increment('stock', $item['quantity']);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Entrada de inventario registrada con éxito'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la entrada: ' . $e->getMessage()
            ], 500);
        }
    }
}
