<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to, $rangeStart, $rangeEnd] = $this->resolveRange($request);
        $orders = $this->ordersBetween($rangeStart, $rangeEnd)->get();
        $summary = $this->buildSummary($orders);

        return view('cashier.reports.index', [
            'orders' => $orders,
            'summary' => $summary,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function print(Request $request)
    {
        [$from, $to, $rangeStart, $rangeEnd] = $this->resolveRange($request);
        $orders = $this->ordersBetween($rangeStart, $rangeEnd)->get();
        $summary = $this->buildSummary($orders);

        return view('cashier.reports.print', [
            'orders' => $orders,
            'summary' => $summary,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function receipt(Order $order)
    {
        abort_if($order->payment_status !== 'paid', 404);

        $order->load(['items', 'payment', 'cashier']);

        return view('cashier.reports.receipt', compact('order'));
    }

    protected function resolveRange(Request $request): array
    {
        $from = $request->query('from')
            ? Carbon::parse($request->query('from'))
            : Carbon::today()->startOfMonth();

        $to = $request->query('to')
            ? Carbon::parse($request->query('to'))
            : Carbon::today();

        $rangeStart = (clone $from)->startOfDay();
        $rangeEnd = (clone $to)->endOfDay();

        return [$from, $to, $rangeStart, $rangeEnd];
    }

    protected function ordersBetween(Carbon $from, Carbon $to)
    {
        return Order::whereBetween('created_at', [$from, $to])
            ->where('payment_status', 'paid')
            ->with(['payment', 'cashier', 'items'])
            ->orderByDesc('created_at');
    }

    protected function buildSummary($orders): array
    {
        return [
            'total_orders' => $orders->count(),
            'total_items' => $orders->sum('total_items'),
            'total_revenue' => $orders->sum('total_amount'),
            'cash_total' => $orders->where('payment_method', 'cash')->sum('total_amount'),
            'qris_total' => $orders->where('payment_method', 'qris')->sum('total_amount'),
        ];
    }
}

