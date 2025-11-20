<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;

class OrderController extends Controller
{
    // Store order from checkout
    public function store(Request $request)
    {
        // Require authentication to create an order. If not authenticated, redirect to register.
        if (!auth()->check()) {
            $return = $request->header('referer') ?: route('cart.checkout');
            return redirect()->route('register', ['return' => $return]);
        }

        $request->validate([
            'address_id' => 'nullable',
        ]);

        // Build order data from session cart
        $items = session('cart.items', []);
        $subtotal = session('cart.total', 0);
        $shipping = 8000;
        $service = 2000;
        $shippingDiscount = -8000;
        $voucher = session('cart.voucher_amount', 0);
        $total = max(0, $subtotal + $shipping + $service + $shippingDiscount - $voucher);

        // Determine customer/contact info
        $customerName = null;
        $customerPhone = null;
        $addressLine = null;

        if (auth()->check()) {
            $user = auth()->user();
            $customerName = $user->name;
            $customerPhone = $user->phone ?? null;
            // if address id provided, try to locate it
            if ($request->address_id) {
                $addr = $user->addresses()->where('id', $request->address_id)->first();
                if ($addr) {
                    $addressLine = $addr->line;
                    $customerName = $addr->name ?? $customerName;
                    $customerPhone = $addr->phone ?? $customerPhone;
                }
            }
        } else {
            // guest: no persisted address; attempt to use session address if set
            $sessAddr = session('guest.address');
            if ($sessAddr && is_array($sessAddr)) {
                $customerName = $sessAddr['name'] ?? null;
                $customerPhone = $sessAddr['phone'] ?? null;
                $addressLine = $sessAddr['line'] ?? null;
            }
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'address_line' => $addressLine,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'service_fee' => $service,
            'discount' => $shippingDiscount,
            'voucher_amount' => $voucher,
            'total' => $total,
            'items' => $items,
            'status' => 'placed',
        ]);

        // Send invoice email if user email available
        $to = null;
        if (auth()->check()) {
            $to = auth()->user()->email;
        } elseif (session('guest.email')) {
            $to = session('guest.email');
        }

        try {
            if ($to) {
                // Provide non-persisted meta to the mailable (payment method, notes)
                $meta = [
                    'payment_method' => 'COD',
                    'notes' => session('cart.notes') ?? session('cart.order_notes') ?? '',
                ];

                Mail::to($to)->send(new InvoiceMail($order, $meta));
            }
        } catch (\Exception $e) {
            // log and continue — don't fail the order if email fails
            logger()->error('Failed to send invoice email: ' . $e->getMessage());
        }

        // clear cart
        session()->forget(['cart.items', 'cart.total', 'cart.count', 'cart.voucher_amount']);

        return redirect()->route('orders.success', ['order' => $order->id]);
    }

    public function success(Order $order)
    {
        return view('orders.success', compact('order'));
    }

    // Show authenticated user's orders with optional filter
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $filter = $request->query('filter');

        $ordersQuery = Order::where('user_id', $user->id)->orderByDesc('created_at');

        if ($filter === 'packed') {
            $ordersQuery->whereIn('status', ['placed', 'processing', 'packed', 'accepted']);
        } elseif ($filter === 'shipped') {
            $ordersQuery->whereIn('status', ['shipped', 'in_transit', 'on_the_way']);
        } elseif ($filter === 'review') {
            $ordersQuery->whereIn('status', ['delivered', 'completed', 'received']);
        } elseif ($filter === 'pending') {
            $ordersQuery->where('status', 'pending');
        }

        $orders = $ordersQuery->get();

        return view('orders.index', compact('orders', 'filter'));
    }
}
