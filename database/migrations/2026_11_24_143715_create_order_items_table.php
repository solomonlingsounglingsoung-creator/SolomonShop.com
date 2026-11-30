<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FrontController extends Controller
{
    public function shop()
    {
        $items = Item::orderBy('id', 'DESC')->paginate(6);

        return view('front.shops', compact('items'));
    }

    public function shopItem($id)
    {
        $item = Item::findOrFail($id);

        return view('front.shop-item', compact('item'));
    }

    public function carts()
    {
        $payments = Payment::all();

        return view('front.carts', compact('payments'));
    }

    public function orderNow(Request $request)
    {
        $request->validate([
            'data' => 'required|string',
            'payment_method' => 'required|exists:payments,id',
            'payment_slip' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'address' => 'required|string|max:1000',
            'phone' => 'required|string|max:30',
        ]);

        $cartItems = json_decode($request->data, true);

        if (!is_array($cartItems) || count($cartItems) === 0) {
            return back()->with('error', 'Your cart is empty!');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $orderItems = [];
        $totalPrice = 0;

        foreach ($cartItems as $cartItem) {

            $itemId = $cartItem['id'] ?? null;

            $quantity = filter_var(
                $cartItem['qty'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$itemId || !$quantity || $quantity < 1) {
                return back()->with('error', 'Invalid cart item!');
            }

            $item = Item::find($itemId);

            if (!$item) {
                return back()->with('error', 'Product not found!');
            }

            $price = (float) $item->price;

            $discount = min(
                100,
                max(0, (float) ($item->discount ?? 0))
            );

            $finalPrice = $price - ($price * $discount / 100);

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

            DB::transaction(function () use (
                $request,
                $user,
                $orderItems,
                $totalPrice
            ) {

                $order = Order::create([
                    'customer_name' => $user->name,
                    'customer_email' => $user->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'total_price' => $totalPrice,
                    'order_status' => 'Pending',
                    'payment_status' => 'Pending',
                ]);

                foreach ($orderItems as $orderItem) {
                    $order->items()->create($orderItem);
                }
            });

            // Save payment slip after successful database transaction
            $paymentSlipPath = $request
                ->file('payment_slip')
                ->store('payment-slips', 'public');

            return redirect()
                ->route('cart.index')
                ->with('success', 'Your order has been placed successfully!');

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Order could not be placed. Please check Laravel log.'
            );
        }
    }
}

