<?php
namespace App\Http\Controllers\User;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderNotification;

class UserCartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('user.cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = session()->get('cart', []);
        $price = $product->discounted_price;

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => $request->quantity,
                "price" => $price,
                "image" => $product->mainImage->image_path ?? 'default.jpg'
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit ajouté au panier!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Quantité mise à jour!');
        }

        return redirect()->back()->with('error', 'Produit non trouvé dans le panier.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produit retiré du panier.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Votre panier est vide.');
        }

        return view('user.cart.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'contact_method' => 'required|in:whatsapp,email',
            'phone' => 'required_if:contact_method,whatsapp',
            'email' => 'required_if:contact_method,email|email',
            'name' => 'required'
        ]);

        $cart = session()->get('cart', []);
        $user = Auth::user();
        $orderDetails = $this->prepareOrderDetails(
            $cart,
            $request->name,
            $request->phone ?? $user->phone,
            $request->email ?? $user->email
        );

        if ($request->contact_method === 'whatsapp') {
            $encodedMessage = urlencode($orderDetails['whatsapp_message']);
            session()->forget('cart');
            return redirect()->away("https://wa.me/658606103?text={$encodedMessage}");
        } else {
            Mail::to('mouotiejospel@gmail.com')->send(new OrderNotification(
                $orderDetails['email_subject'],
                $orderDetails['name'],
                $orderDetails['phone'],
                $orderDetails['email'],
                $orderDetails['items'],
                $orderDetails['total'],
                $orderDetails['whatsapp_link']
            ));

            session()->forget('cart');
            return redirect()->route('user.cart.index')->with('success', 'Commande confirmée par email!');
        }
    }

    private function prepareOrderDetails($cart, $name, $phone, $email)
    {
        $items = [];
        $total = 0;
        $internationalPhone = preg_replace('/^0/', '33', $phone); // Convertit en format international

        foreach ($cart as $id => $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $total += $itemTotal;

            $items[] = [
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $itemTotal,
                'image' => $item['image']
            ];
        }

        $whatsappLink = "https://wa.me/$internationalPhone";

        $whatsappMessage = "Nouvelle commande de *$name*\n";
        $whatsappMessage .= "📞 Téléphone: $phone\n";
        $whatsappMessage .= "📧 Email: $email\n\n";
        $whatsappMessage .= "📦 *Détails de la commande*:\n";

        foreach ($items as $item) {
            $whatsappMessage .= "--------------------------------\n";
            $whatsappMessage .= "🛒 *{$item['name']}*\n";
            $whatsappMessage .= "Quantité: {$item['quantity']}\n";
            $whatsappMessage .= "Prix unitaire: {$item['price']} €\n";
            $whatsappMessage .= "Total: {$item['total']} €\n";
        }

        $whatsappMessage .= "\n💵 *Total de la commande*: $total €\n";
        $whatsappMessage .= "\n$whatsappLink";

        return [
            'whatsapp_message' => $whatsappMessage,
            'email_subject' => "Nouvelle commande de $name",
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'items' => $items,
            'total' => $total,
            'whatsapp_link' => $whatsappLink
        ];
    }
}
