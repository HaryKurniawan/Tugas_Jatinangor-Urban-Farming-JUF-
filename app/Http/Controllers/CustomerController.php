<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipping;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $products = Product::where('is_active', true)->get();
        $notifications = Notification::forUser($user->id)->latest()->get();
        $unreadCount = Notification::forUser($user->id)->unread()->count();
        $cart = session()->get('cart', []);
        $orders = Order::where('user_id', $user->id)->latest()->get();

        return view('customer.dashboard', compact('user', 'products', 'notifications', 'unreadCount', 'cart', 'orders'));
    }

    public function catalog()
    {
        $user = Auth::user();
        $products = Product::where('is_active', true)->get();

        return view('customer.catalog', compact('user', 'products'));
    }

    public function cart()
    {
        $user = Auth::user();
        $cart = session()->get('cart', []);

        return view('customer.cart', compact('user', 'cart'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        $cart = session()->get('cart', []);

        $cart[$request->product_id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'type' => $product->type,
            'price' => Auth::user()->customer_type === 'Katering' ? $product->price_per_kg : $product->price_per_pack,
            'unit' => Auth::user()->customer_type === 'Katering' ? 'kg' : 'pack',
            'qty' => $request->qty,
            'stock' => $product->stock,
        ];

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);

        if ($request->qty == 0) {
            unset($cart[$request->product_id]);
        } else {
            $cart[$request->product_id]['qty'] = $request->qty;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function checkout()
    {
        $user = Auth::user();
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong.');
        }

        // Check minimum order for Reguler
        if ($user->customer_type === 'Reguler') {
            $totalPacks = collect($cart)->sum('qty');
            if ($totalPacks < 3) {
                return back()->with('error', 'Minimal pemesanan Reguler adalah 3 kemasan.');
            }
        }

        return view('customer.checkout', compact('user', 'cart'));
    }

    public function placeOrder(Request $request)
    {
        $user = Auth::user();
        $cart = session()->get('cart', []);

        $request->validate([
            'receiver_name' => 'required|string',
            'receiver_phone' => 'required|string',
            'receiver_address' => 'required|string',
            'receiver_subdistrict' => 'required|string',
            'receiver_city' => 'required|string',
            'shipping_method' => 'required|in:Ambil Sendiri,Diantar Operasional JUF,GoSend',
            'payment_method' => 'required|in:Tunai di Kebun,COD,ShopeePay,Transfer Bank',
        ]);

        // Calculate totals
        $totalPayment = 0;
        foreach ($cart as $item) {
            $totalPayment += $item['price'] * $item['qty'];
        }

        $shippingFee = match($request->shipping_method) {
            'Diantar Operasional JUF' => $user->customer_type === 'Katering' ? 10000 : 5000,
            default => 0,
        };

        $totalPayment += $shippingFee;

        // Determine initial status
        $requiresPaymentProof = in_array($request->payment_method, ['ShopeePay', 'Transfer Bank']);
        $initialStatus = $requiresPaymentProof ? 'Menunggu Pembayaran' : 'Sedang Diproses';

        // Create order
        $order = Order::create([
            'invoice_number' => $this->generateInvoiceNumber(),
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_type' => $user->customer_type,
            'total_payment' => $totalPayment,
            'status' => $initialStatus,
            'receiver_name' => $request->receiver_name,
            'receiver_phone' => $request->receiver_phone,
            'receiver_address' => $request->receiver_address,
            'receiver_subdistrict' => $request->receiver_subdistrict,
            'receiver_city' => $request->receiver_city,
            'shipping_method' => $request->shipping_method,
            'shipping_fee' => $shippingFee,
            'payment_method' => $request->payment_method,
            'status_logs' => [
                ['status' => $initialStatus, 'timestamp' => now()->toIso8601String()],
            ],
        ]);

        // Create order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'vegetable_type' => $item['type'],
                'qty' => $item['qty'],
                'unit' => $item['unit'],
                'price' => $item['price'],
            ]);

            // Update stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['qty']);
        }

        // Clear cart
        session()->forget('cart');

        // Create notification
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Pesanan Dibuat',
            'message' => "Pesanan {$order->invoice_number} berhasil dibuat dengan status: {$order->status}.",
        ]);

        Notification::create([
            'user_id' => 'admin',
            'title' => 'Pesanan Baru Masuk',
            'message' => "Pesanan baru {$order->invoice_number} dari {$user->name} ({$user->customer_type}).",
        ]);

        return redirect()->route('customer.orders')
            ->with('success', "Pesanan {$order->invoice_number} berhasil dibuat!");
    }

    public function orders()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->latest()->get();

        return view('customer.orders', compact('user', 'orders'));
    }

    public function orderDetail($id)
    {
        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->with('items')->findOrFail($id);

        return view('customer.order-detail', compact('user', 'order'));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'address' => 'nullable|string',
            'subdistrict' => 'nullable|string',
            'city' => 'nullable|string',
        ]);

        $user->update($request->only(['name', 'phone', 'address', 'subdistrict', 'city']));

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function markNotificationsRead()
    {
        $user = Auth::user();
        Notification::forUser($user->id)->unread()->update(['is_read' => true]);

        return back();
    }

    private function generateInvoiceNumber(): string
    {
        $today = now()->format('Ymd');
        $count = Order::whereDate('created_at', now())->count() + 1;
        return 'INV/' . $today . '/' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}
