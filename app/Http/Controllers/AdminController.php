<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\QCRecord;
use App\Models\StockHistory;
use App\Models\FinancialRecord;
use App\Models\MitraDistribution;
use App\Models\MitraDistributionItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403);
        }

        $orders = Order::with('user')->latest()->get();
        $products = Product::all();
        $qcRecords = QCRecord::latest()->get();
        $stockHistory = StockHistory::latest()->get();
        $mitraDists = MitraDistribution::with('items')->latest()->get();
        $financials = FinancialRecord::latest()->get();
        $mitraUsers = User::where('customer_type', 'Mitra')->get();

        return view('admin.dashboard', compact(
            'user', 'orders', 'products', 'qcRecords', 'stockHistory',
            'mitraDists', 'financials', 'mitraUsers'
        ));
    }

    public function updateOrderStatus(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        $request->validate([
            'status' => 'required|string',
        ]);

        $order->update(['status' => $request->status]);
        $order->addStatusLog($request->status);

        Notification::create([
            'user_id' => $order->user_id,
            'title' => 'Perubahan Status Pesanan',
            'message' => "Pesanan {$order->invoice_number} berubah status: {$request->status}.",
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function validatePayment(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        $request->validate([
            'is_valid' => 'required|boolean',
        ]);

        if ($request->is_valid) {
            $order->update(['status' => 'Diproses']);
            $order->addStatusLog('Diproses');

            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pembayaran Diterima',
                'message' => "Pembayaran untuk pesanan {$order->invoice_number} telah diterima.",
            ]);
        } else {
            $order->update([
                'status' => 'Menunggu Pembayaran',
                'payment_proof_url' => null,
            ]);
            $order->addStatusLog('Menunggu Pembayaran');

            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pembayaran Ditolak',
                'message' => "Pembayaran untuk pesanan {$order->invoice_number} ditolak. Silakan upload kembali.",
            ]);
        }

        return back()->with('success', 'Validasi pembayaran berhasil.');
    }

    public function storeQC(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'vegetable' => 'required|string',
            'harvest_weight_kg' => 'required|numeric|min:0',
            'resulting_packs' => 'required|integer|min:1',
            'officer_name' => 'required|string',
            'notes' => 'nullable|string',
            'checklist' => 'required|array',
        ]);

        $qc = QCRecord::create($request->all());

        // Add to stock
        $product = Product::where('type', $request->vegetable)->first();
        if ($product) {
            $product->increment('stock', $request->resulting_packs);

            StockHistory::create([
                'date' => now(),
                'vegetable' => $request->vegetable,
                'type' => 'in',
                'qty' => $request->resulting_packs,
                'description' => "Hasil QC Lolos ({$qc->id})",
            ]);
        }

        Notification::create([
            'user_id' => 'admin',
            'title' => 'QC Lolos & Stok Bertambah',
            'message' => "QC untuk {$request->vegetable} selesai. Stok bertambah {$request->resulting_packs} kemasan.",
        ]);

        return back()->with('success', 'Record QC berhasil disimpan.');
    }

    public function updateStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer',
            'type' => 'required|in:in,out',
            'description' => 'required|string',
        ]);

        $product = Product::find($request->product_id);

        if ($request->type === 'in') {
            $product->increment('stock', $request->qty);
        } else {
            if ($product->stock < $request->qty) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
            $product->decrement('stock', $request->qty);
        }

        StockHistory::create([
            'date' => now(),
            'vegetable' => $product->type,
            'type' => $request->type,
            'qty' => $request->qty,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Stok berhasil diperbarui.');
    }

    public function createDistribution(Request $request)
    {
        $request->validate([
            'mitra_id' => 'required|exists:users,id',
            'items' => 'required|array',
        ]);

        $mitra = User::find($request->mitra_id);

        $distribution = MitraDistribution::create([
            'date' => now(),
            'mitra_id' => $mitra->id,
            'mitra_name' => $mitra->name,
            'status' => 'Didistribusikan',
        ]);

        foreach ($request->items as $item) {
            MitraDistributionItem::create([
                'mitra_distribution_id' => $distribution->id,
                'vegetable' => $item['vegetable'],
                'distributed_qty' => $item['qty'],
            ]);

            // Update stock
            $product = Product::where('type', $item['vegetable'])->first();
            if ($product) {
                $product->decrement('stock', $item['qty']);

                StockHistory::create([
                    'date' => now(),
                    'vegetable' => $item['vegetable'],
                    'type' => 'out',
                    'qty' => $item['qty'],
                    'description' => "Distribusi ke Mitra {$mitra->name}",
                ]);
            }
        }

        Notification::create([
            'user_id' => $mitra->id,
            'title' => 'Distribusi Harian Diterima',
            'message' => 'Admin telah mendistribusikan sayuran segar hari ini.',
        ]);

        return back()->with('success', 'Distribusi berhasil dibuat.');
    }

    public function storeFinancial(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'category' => 'required|string',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
        ]);

        FinancialRecord::create($request->all());

        return back()->with('success', 'Catatan keuangan berhasil disimpan.');
    }
}
