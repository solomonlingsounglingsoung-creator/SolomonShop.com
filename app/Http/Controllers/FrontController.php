<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FrontController extends Controller
{
    // Shop page
    public function shop()
    {
        $items = Item::orderBy('id', 'DESC')->paginate(6);

        return view('front.shops', compact('items'));
    }

    // Single product page
    public function shopItem($id)
    {
        $item = Item::findOrFail($id);

        $relatedItems = Item::where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->take(4)
            ->get();

        return view('front.shop-item', compact(
            'item',
            'relatedItems'
        ));
    }

    // Cart page
    public function carts()
    {
        $payments = Payment::all();

        return view('front.carts', compact('payments'));
    }

    // Checkout page
    public function checkout()
    {
        $payments = Payment::all();

        return view('front.checkout', compact('payments'));
    }

    // Place Order
    public function orderNow(Request $request)
    {
        // Check login
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Validate request
        $validated = $request->validate([
            'cart_data' => 'required|string',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'payment_method' => 'required|exists:payments,id',
            'payment_slip' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'address' => 'required|string|max:1000',
            'phone' => 'required|string|max:30',
            'note' => 'nullable|string|max:1000',
        ]);

        // Decode cart data
        $cartItems = json_decode($request->cart_data, true);

        if (!is_array($cartItems) || empty($cartItems)) {
            return back()->withInput()
                ->with('error', 'Your cart is empty!');
        }

        $orderItems = [];
        $totalPrice = 0;

        // Calculate order total
        foreach ($cartItems as $cartItem) {

            $itemId = $cartItem['id'] ?? null;

            $quantity = filter_var(
                $cartItem['qty'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                !filter_var($itemId, FILTER_VALIDATE_INT) ||
                !$quantity ||
                $quantity < 1 ||
                $quantity > 99
            ) {
                return back()->withInput()
                    ->with('error', 'Invalid cart item!');
            }

            $item = Item::find($itemId);

            if (!$item) {
                return back()->withInput()
                    ->with('error', 'Product not found!');
            }

            // Always get price from database
            $price = (float) $item->price;

            $discount = min(
                100,
                max(0, (float) ($item->discount ?? 0))
            );

            $finalPrice = round(
                $price - ($price * $discount / 100),
                2
            );

            $subtotal = round($finalPrice * $quantity, 2);

            $totalPrice += $subtotal;

            $orderItems[] = [
                'item_id' => $item->id,
                'quantity' => $quantity,
                'price' => $finalPrice,
                'subtotal' => $subtotal,
            ];
        }

        $paymentSlipPath = null;

        try {

            // Upload payment slip
            $paymentSlipPath = $request
                ->file('payment_slip')
                ->store('payment-slips', 'public');

            // Save order and order items together
            DB::transaction(function () use (
                $request,
                $user,
                $orderItems,
                $totalPrice,
                $paymentSlipPath
            ) {

                // Create main order
                $order = Order::create([
                    'user_id' => $user->id,

                    'voucher_no' => 'ORD-' . strtoupper(Str::random(10)),

                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email,

                    'phone' => $request->phone,
                    'address' => $request->address,

                    'payment_id' => $request->payment_method,
                    'payment_slip' => $paymentSlipPath,

                    // Existing columns
                    'total' => $totalPrice,
                    'status' => 'Pending',

                    // Additional columns
                    'total_price' => $totalPrice,
                    'order_status' => 'Pending',
                    'payment_status' => 'Pending',

                    // Fix: note is required in your database
                    'note' => $request->note ?? '',
                ]);

                // Save order items
                foreach ($orderItems as $orderItem) {
                    $order->items()->create($orderItem);
                }
            });

            // Order successfully saved
            return redirect()
                ->route('item-carts.carts')
                ->with('success', 'Your order has been placed successfully!');

        } catch (\Throwable $e) {

            // Delete uploaded slip if saving failed
            if ($paymentSlipPath) {
                Storage::disk('public')->delete($paymentSlipPath);
            }

            // Write actual error to Laravel log
            report($e);

            return back()->withInput()
                ->with('error', 'Order failed! Please check Laravel log.');
        }
    }
}