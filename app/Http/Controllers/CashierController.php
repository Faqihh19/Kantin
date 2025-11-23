<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $ordersQuery = Order::with(['items', 'payment'])->latest();

        if ($status) {
            $ordersQuery->where('status', $status);
        } else {
            $ordersQuery->where('status', 'waiting_payment');
        }

        $orders = $ordersQuery->get();

        return view('cashier.index', compact('orders', 'status'));
    }

    public function detail(Order $order)
    {
        $order->load(['items', 'payment']);

        return response()->json($order);
    }

    public function confirmPayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_type' => ['required', 'in:cash,qris'],
            'amount_paid' => ['nullable', 'integer', 'min:0'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        if ($order->status !== 'waiting_payment') {
            return back()->with('error', 'Order sudah diproses.');
        }

        if ($request->payment_type === 'cash' && (int) $request->amount_paid < $order->total_amount) {
            return back()->with('error', 'Nominal cash kurang dari total pesanan.');
        }

        DB::transaction(function () use ($request, $order) {
            $payment = $order->payment ?? $order->payment()->create([
                'method' => $request->payment_type,
                'amount_due' => $order->total_amount,
            ]);
            $payment->method = $request->payment_type;
            $payment->reference = $request->reference;
            $payment->status = 'confirmed';

            if ($request->payment_type === 'cash') {
                $amountPaid = (int) $request->amount_paid;
                $payment->amount_paid = $amountPaid;
                $payment->change_amount = $amountPaid - $order->total_amount;
            } else {
                $payment->amount_paid = $order->total_amount;
                $payment->change_amount = 0;
            }

            $payment->confirmed_by = Auth::id();
            $payment->save();

            $order->update([
                'status' => 'paid',
                'payment_status' => 'paid',
                'cashier_id' => Auth::id(),
            ]);
        });

        ActivityLogger::log('payment_confirmed', 'Kasir mengonfirmasi pembayaran ' . $order->code);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }
}
