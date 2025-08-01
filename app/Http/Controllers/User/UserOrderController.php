<?php
namespace App\Http\Controllers\User;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Mail\OrderConfirmation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserOrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'required|string',
            'address' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        $total = 0;

        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->name,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'address' => $request->address,
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach($cart as $id => $details) {
            $order->items()->create([
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        // Envoyer l'email à l'admin
        Mail::to(config('mail.admin_address'))->send(new OrderConfirmation($order));

        // Vider le panier
        session()->forget('cart');

        return redirect()->route('user.orders.confirmation', $order);
    }

    public function confirmation(Order $order)
    {
        return view('user.orders.confirmation', compact('order'));
    }
}