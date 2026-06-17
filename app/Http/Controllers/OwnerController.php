<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\FinancialRecord;
use App\Models\MitraDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user->isOwner()) {
            abort(403);
        }

        $orders = Order::with('user')->latest()->get();
        $financials = FinancialRecord::latest()->get();
        $mitras = User::where('customer_type', 'Mitra')->get();
        $mitraDists = MitraDistribution::with('items')->latest()->get();

        // Calculate financial aggregates
        $totalIncome = $financials->where('type', 'income')->sum('amount');
        $totalExpense = $financials->where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        // Get vegetable popularity data
        $vegPopularity = $this->getVegPopularity($orders, $mitraDists);

        // Get mitra performance data
        $mitraPerformance = $this->getMitraPerformance($mitras, $mitraDists);

        // Get timeline data
        $timelineData = $this->getTimelineData($financials);

        return view('owner.dashboard', compact(
            'user', 'orders', 'financials', 'mitras', 'mitraDists',
            'totalIncome', 'totalExpense', 'netProfit',
            'vegPopularity', 'mitraPerformance', 'timelineData'
        ));
    }

    private function getVegPopularity($orders, $mitraDists)
    {
        $counts = ['Selada' => 0, 'Pakcoy' => 0, 'Kangkung' => 0, 'Bayam' => 0];

        foreach ($orders as $order) {
            if (in_array($order->status, ['Selesai', 'Sedang Dikirim', 'Sedang Dikemas'])) {
                foreach ($order->items as $item) {
                    if (isset($counts[$item->vegetable_type])) {
                        $counts[$item->vegetable_type] += $item->qty;
                    }
                }
            }
        }

        foreach ($mitraDists as $md) {
            foreach ($md->items as $item) {
                if (isset($counts[$item->vegetable]) && $item->sold_qty) {
                    $counts[$item->vegetable] += $item->sold_qty;
                }
            }
        }

        return collect($counts)->map(fn($value, $key) => ['name' => $key, 'value' => $value])->values();
    }

    private function getMitraPerformance($mitras, $mitraDists)
    {
        return $mitras->map(function ($mitra) use ($mitraDists) {
            $myDists = $mitraDists->where('mitra_id', $mitra->id);
            $totalSold = $myDists->flatMap->items->sum('sold_qty');
            $totalReturn = $myDists->flatMap->items->sum('return_qty');

            return [
                'name' => Str::limit($mitra->name, 15),
                'Terjual' => $totalSold,
                'Retur' => $totalReturn,
            ];
        });
    }

    private function getTimelineData($financials)
    {
        return $financials->groupBy('date')->map(function ($dayFin, $date) {
            $inc = $dayFin->where('type', 'income')->sum('amount');
            $exp = $dayFin->where('type', 'expense')->sum('amount');

            return [
                'date' => \Carbon\Carbon::parse($date)->locale('id')->isoFormat('DD MMM'),
                'Pendapatan' => $inc,
                'Pengeluaran' => $exp,
            ];
        })->values();
    }
}
