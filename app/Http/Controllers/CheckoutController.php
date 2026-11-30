<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('front.checkout');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:1000',
            'cart_data' => 'required|json',
        ]);

        $cart = json_decode($validated['cart_data'], true);

        if (!is_array($cart) || empty($cart)) {
            return back()->withErrors([
                'cart_data' => 'Your cart is empty.',
            ])->withInput();
        }

        $quantities = [];

        foreach ($cart as $row) {
            if (
                !isset($row['id'], $row['qty']) ||
                !is_numeric($row['id']) ||
                !is_numeric($row['qty']) ||
                (int) $row['id'] < 1 ||
                (int) $row['qty'] < 1 ||
                (int) $row['qty'] > 99
            ) {
                return back()->withErrors([
                    'cart_data' => 'Invalid cart information.',
                ])->withInput();
            }

            $id = (int) $row['id'];
            $qty = (int) $row['qty'];

            $quantities[$id] = ($quantities[$id] ?? 0) + $qty;
        }

        if (count($quantities) !== count($cart)) {
            // Duplicate product IDs are combined below.
            // This is allowed.
        }

        $products = Item::whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($quantities)) {
            return back()->withErrors([
                'cart_data' => 'One or more products are no longer available.',
            ])->withInput();
        }

        try {
            DB::transaction(function () use (
                $validated,
                $quantities,
                $products
            ) {
                $total = 0;

                foreach ($quantities as $id => $qty) {
                    $total += (float) $products[$id]->price * $qty;
                }

                $order = Order::create([
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'] ?? null,
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'item_id' => null,
                    'quantity' => null,
                    'total_price' => $total,
                    'order_status' => 'Pending',
                    'payment_status' => 'Unpaid',
                ]);

                foreach ($quantities as $id => $qty) {
                    $item = $products[$id];
                    $price = (float) $item->price;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_id' => $item->id,
                        'quantity' => $qty,
                        'price' => $price,
                        'subtotal' => $price * $qty,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'cart_data' => 'Unable to place your order. Please try again.',
            ])->withInput();
        }

        return redirect()
            ->route('shop')
            ->with('order_success', 'Your order has been placed successfully!');
    }
}
