<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\WebhookEvent;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth = $startOfLastMonth->copy()->endOfMonth();

        $revenueThisMonth = $this->revenueBetween($startOfMonth, $now);
        $revenueLastMonth = $this->revenueBetween($startOfLastMonth, $endOfLastMonth);

        $ordersThisMonth = Order::query()->whereBetween('created_at', [$startOfMonth, $now])->count();
        $ordersLastMonth = Order::query()->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();

        $series = $this->revenueSeries(14);

        return view('admin.dashboard', [
            'revenue' => $revenueThisMonth,
            'revenueChange' => $this->percentageChange($revenueLastMonth, $revenueThisMonth),
            'ordersCount' => $ordersThisMonth,
            'ordersChange' => $this->percentageChange($ordersLastMonth, $ordersThisMonth),
            'inTransitCount' => Shipment::query()->whereIn('status', [
                ShipmentStatus::PickedUp->value,
                ShipmentStatus::InTransit->value,
                ShipmentStatus::OutForDelivery->value,
            ])->count(),
            'deliveredThisMonth' => Shipment::query()
                ->where('status', ShipmentStatus::Delivered->value)
                ->whereBetween('delivered_at', [$startOfMonth, $now])
                ->count(),
            'series' => $series,
            'needsShipment' => Order::query()
                ->with('items')
                ->where('status', OrderStatus::Paid)
                ->oldest('paid_at')
                ->take(5)
                ->get(),
            'activeShipments' => Shipment::query()
                ->with(['order', 'tracks'])
                ->whereIn('status', [
                    ShipmentStatus::Requested->value,
                    ShipmentStatus::PickedUp->value,
                    ShipmentStatus::InTransit->value,
                    ShipmentStatus::OutForDelivery->value,
                ])
                ->latest('requested_at')
                ->take(5)
                ->get(),
            'recentOrders' => Order::query()
                ->with(['items', 'shipment'])
                ->latest()
                ->take(6)
                ->get(),
            'webhookEvents' => WebhookEvent::query()->latest('received_at')->take(5)->get(),
        ]);
    }

    private function revenueBetween(\DateTimeInterface $from, \DateTimeInterface $to): int
    {
        return (int) Order::query()
            ->paidOrLater()
            ->whereBetween('paid_at', [$from, $to])
            ->sum('total');
    }

    /**
     * @return Collection<int, array{label: string, date: string, value: int}>
     */
    private function revenueSeries(int $days): Collection
    {
        $start = today()->subDays($days - 1);
        $orders = Order::query()
            ->paidOrLater()
            ->where('paid_at', '>=', $start)
            ->get(['paid_at', 'total']);

        return collect(range($days - 1, 0))->map(function (int $offset) use ($orders): array {
            $date = today()->subDays($offset);

            return [
                'label' => $date->translatedFormat('j M'),
                'date' => $date->toDateString(),
                'value' => (int) $orders
                    ->filter(fn (Order $order): bool => $order->paid_at?->isSameDay($date))
                    ->sum('total'),
            ];
        })->values();
    }

    private function percentageChange(int $previous, int $current): ?float
    {
        if ($previous === 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
