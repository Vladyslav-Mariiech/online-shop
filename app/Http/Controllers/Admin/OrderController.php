<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Список заказов (админка)
     */
    public function index()
    {
        $orders = Order::with('items.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Просмотр заказа (админка)
     */
    public function show(Order $order)
    {
        $order->load('items.product');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Форма редактирования заказа
     */
    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Обновление статуса заказа
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:waiting,processing,done,canceled'
        ]);

        $order->update([
            'status' => $validated['status']
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Статус заказа обновлён');
    }

    /**
     * Удаление заказа (опционально)
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Заказ удалён');
    }
}
