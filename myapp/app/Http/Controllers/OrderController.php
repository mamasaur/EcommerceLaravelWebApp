<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Show the checkout form
     */
    public function checkout()
    {
        // If cart is empty, redirect back to shop
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        // Calculate cart total
        $cartTotal = 0;
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $cartTotal += $product->price * $quantity;
            }
        }

        return view('checkout.index', compact('cartTotal'));
    }

    /**
     * Place an order with database transaction
     */
    public function place(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
        ]);

        // Get cart from session
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // 2. Check stock one last time and start a database transaction
        try {
            DB::beginTransaction();

            // Check stock for every item in cart
            foreach ($cart as $productId => $quantity) {
                $product = Product::findOrFail($productId);
                if ($product->stock < $quantity) {
                    // If not enough stock, roll back and redirect
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'The product "' . $product->name . '" does not have enough stock.');
                }
            }

            // Calculate total
            $totalPrice = 0;
            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);
                if ($product) {
                    $totalPrice += $product->price * $quantity;
                }
            }

            // 3. Create the Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'shipping_name' => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_phone' => $request->shipping_phone,
            ]);

            // 4. Create the Order Items (pivot table) and update stock
            foreach ($cart as $productId => $quantity) {
                $product = Product::findOrFail($productId);
                
                // Attach the product to the order with quantity and price
                $order->products()->attach($productId, [
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);

                // Update the product's stock
                $product->stock -= $quantity;
                $product->save();
            }

            // 5. Commit the transaction
            DB::commit();

            // 6. Clear the cart
            session()->forget('cart');

            // 7. Redirect to confirmation page
            return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully! Thank you for your purchase.');

        } catch (\Exception $e) {
            // If anything goes wrong, roll back
            DB::rollBack();
            return redirect()->route('checkout.checkout')->with('error', 'An error occurred while placing your order. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show order confirmation
     */
    public function show($id)
    {
        $order = Order::with('products')->find($id);

        if (!$order || $order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('checkout.confirmation', ['order' => $order]);
    }

    /**
     * Show user's orders
     */
    public function myOrders()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = $user->orders()->with('products')->get();
        return view('checkout.orders', ['orders' => $orders]);
    }
}
