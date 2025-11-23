<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:cash,qris'],
            'items' => ['required'],
        ]);

        $itemsPayload = $validated['items'];
        if (is_string($itemsPayload)) {
            $itemsPayload = json_decode($itemsPayload, true) ?? [];
        }

        if (!is_array($itemsPayload) || empty($itemsPayload)) {
            return back()->withErrors(['items' => 'Keranjang masih kosong.'])->withInput();
        }

        $order = DB::transaction(function () use ($validated, $itemsPayload) {
            $code = 'ORD-' . strtoupper(Str::random(6));
            $order = Order::create([
                'code' => $code,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'status' => 'waiting_payment',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'total_items' => 0,
                'total_amount' => 0,
            ]);

            $totalItems = 0;
            $totalAmount = 0;

            foreach ($itemsPayload as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                $qty = (int) ($item['quantity'] ?? 0);

                if ($qty < 1) {
                    continue;
                }

                if ($menu->stock < $qty) {
                    abort(422, "Stok {$menu->name} tidak mencukupi.");
                }

                $subtotal = $menu->price * $qty;
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $menu->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);

                $menu->decrement('stock', $qty);

                $totalItems += $qty;
                $totalAmount += $subtotal;
            }

            if ($totalItems === 0) {
                throw ValidationException::withMessages([
                    'items' => 'Keranjang tidak valid.',
                ]);
            }

            $order->update([
                'total_items' => $totalItems,
                'total_amount' => $totalAmount,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'amount_due' => $totalAmount,
            ]);

            return $order->fresh(['items', 'payment']);
        });

        ActivityLogger::log('order_created', 'Customer membuat pesanan ' . $order->code, $request);

        return view('orders.summary', compact('order'));
    }

    public function show(string $code)
    {
        $order = Order::where('code', $code)->with(['items', 'payment'])->firstOrFail();

        return view('orders.summary', compact('order'));
    }

    public function qris(string $code)
    {
        $order = Order::where('code', $code)->with('payment')->firstOrFail();

        if ($order->payment_method !== 'qris') {
            abort(404);
        }

        return view('orders.qris', compact('order'));
    }
}
