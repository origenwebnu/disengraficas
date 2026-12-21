<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderRequestController extends Controller
{
    /** Solicitud de pedido / cotización (sin pago en línea). */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:5000',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = (int) $data['quantity'];
        $unit = (float) $product->price;
        $line = $unit * $qty;

        $order = Order::create([
            'order_number' => 'DG-'.strtoupper(dechex(time())),
            'status' => 'pending',
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'company' => $data['company'] ?? null,
            'notes' => $data['notes'] ?? null,
            'total' => $line,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $qty,
            'unit_price' => $unit,
            'line_total' => $line,
        ]);

        return back()->with('success', 'Recibimos tu solicitud de pedido. Te contactaremos pronto.');
    }
}