<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminOrderController extends Controller
{
    // Mostrar la lista de órdenes
    public function index()
    {
        $orders = Order::with('items.product')->latest()->get();

        return Inertia::render('Admin/OrdersAdmin', [
            'orders' => $orders
        ]);
    }

    // Actualizar el estado de la orden
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,shipped,completed,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('message', 'Estado de la orden actualizado correctamente.');
    }
}
