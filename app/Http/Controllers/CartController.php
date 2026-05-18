<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image_url,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);
        session()->put('cart_count', $this->getCartCount());
        return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            session()->put('cart_count', $this->getCartCount());
        }

        return redirect()->route('cart.index')->with('success', 'Товар удалён из корзины!');
    }

    public function clear()
    {
        session()->forget('cart');
        session()->put('cart_count', $this->getCartCount());
        return redirect()->route('cart.index')->with('success', 'Корзина очищена.');
    }
    private function getCartCount()
    {
        $cart = session()->get('cart', []);
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }
}
