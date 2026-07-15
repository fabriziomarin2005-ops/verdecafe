<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        //  Validación estricta de los datos que vienen del frontend
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            // Iniciamos la transacción: Si algo falla, NADA se guarda
            DB::beginTransaction();

            $totalAmount = 0;
            $orderItemsData = [];

            //  Procesamos cada producto del carrito
            foreach ($request->items as $item) {
                // Bloqueo pesimista: bloquea la fila del producto hasta terminar la transacción
                $product = Product::where('id', $item['id'])->lockForUpdate()->first();

                if ($product->stock < $item['cantidad']) {
                    throw new Exception("Stock insuficiente para la planta: {$product->name}");
                }

                $subtotal = $product->price * $item['cantidad'];
                $totalAmount += $subtotal;

                // Restamos el inventario real
                $product->stock -= $item['cantidad'];
                $product->save();

                // Preparamos el arreglo para la tabla order_items
                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['cantidad'],
                    'price' => $product->price, // El precio exacto al momento de la compra
                ];
            }

            //  Creamos la orden principal
            $order = Order::create([
                'user_id' => auth()->check() ? auth()->id() : null, // Por si compran logueados o como invitados
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'delivery_address' => $request->delivery_address,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            //  Insertamos los detalles de la orden
            $order->items()->createMany($orderItemsData);

            // Confirmamos los cambios en la base de datos
            DB::commit();

            return response()->json([
                'message' => '¡Orden procesada con éxito!',
                'order_id' => $order->id
            ], 201);

        } catch (Exception $e) {
            // Si algo falló (ej. falta de stock), revertimos todo
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
