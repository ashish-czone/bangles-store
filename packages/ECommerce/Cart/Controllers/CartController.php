<?php

namespace Czone\ECommerce\Cart\Controllers;

use Czone\ECommerce\Cart\Models\Cart;
use Czone\ECommerce\Cart\Models\CartItem;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductVariant;
use function foo\func;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CartController extends Controller
{

    public function blockCart(){
        $cart = Cart::currentcart()->with(['cartItems' => function($query){
            $query->with('cartable');
        }])->first();
        return $cart ?: [];
    }

	public function compactCart(){
		// getting used in checkout process
		$cart = Cart::currentcart()->with(['cartItems' => function($query){
			$query->with(['cartable'=>function($query){
				$query->with(['taxClass.taxRules']);
			}]);

		}])->first();
		return view('cart::blocks.cart_sidebar', compact('cart'));
	}

    public function view(){

        $cart = Cart::currentcart()->with(['cartItems' => function($query){
            $query->with('cartable');
        }])->first();

        return response()->view('cart::cart.index', compact('cart'));
    }

    public function removeItem($cartItemId){
	    $cartItem = CartItem::findOrFail($cartItemId);
	    $cartItem->delete();
	    if(\Request::ajax() || \Request::wantsJson()){
	    	return $cartItem;
	    }else{
	    	return redirect()->back()->with('success', 'Item has been removed from your cart');
	    }
    }

    public function update(Request $request){
    	if(\Request::input('cartItems'))
	    {
		    foreach (\Request::input('cartItems') as $cartItem){
			    $cartItemObj = CartItem::findOrFail($cartItem['id']);
			    $cartItemObj->quantity = $cartItem['quantity'];

			    $cartItemObj->save();

		    }

	    }else{
		    if(\Request::ajax() || \Request::wantsJson()){
			    return [];
		    }else{
			    return redirect()->back()->with('success', 'Cart is empty');
		    }
	    }

	    if(\Request::ajax() || \Request::wantsJson()){
		    return [];
	    }else{
		    return redirect()->back()->with('success', 'Cart has been updated');
	    }
    }

    public function save(){
        if(!\Request::input('product_id')){
            throw new \RuntimeException('Invalid argument supplied');
        }

        if(\Request::input('has_variants')){
            $productVariant = ProductVariant::findOrFail(\Request::input('product_id'));
        }else{
            $product = Product::findOrFail(\Request::input('product_id'));
        }
        $quantity = \Request::input('quantity', 1);
        $cart = Cart::currentcart()->with('cartItems')->first();
        $amount = isset($product)? $product->price*$quantity: $productVariant->price*$quantity;
        if(!$cart){
            $cart = $this->createNewCart($amount);
        }else{
            $cart->amount += $amount;
            $cart->save();
        }

        ///Insert cart item now
        $cartItem = CartItem::where('cart_id', $cart->getKey());
        if(isset($product)){
            $cartItem->where('cartable_id', $product->getKey());
        }
        if(isset($productVariant)){
            $cartItem->where('cartable_id', $productVariant->getKey());
        }
        $cartItem = $cartItem->first();
        if(!$cartItem){
            $cartItem = app(CartItem::class);
            $cartItem->cart_id = $cart->getKey();
            if(isset($product)){
                $cartItem->cartable_id = $product->getKey();
	            $cartItem->cartable_type = 'products';
            }

            if(isset($productVariant)){
                $cartItem->cartable_id = $productVariant->getKey();
	            $cartItem->cartable_type = 'product_variants';
            }
            $cartItem->quantity = $quantity;
        }else{
            $cartItem->quantity += $quantity;
        }



        $cartItem->save();
        $cart->load('cartItems.cartable');

	    if(\Request::ajax() || \Request::wantsJson()){
		    return $cart;
	    }else{
		    return redirect()->back()->with('success', 'Cart has been updated');
	    }


    }

    protected function createNewCart($amount){
        $cart = app(Cart::class);
        /*if(\Auth::user()){
            $cart->user_id = \Auth::id();
        }else{
            $token = hash_hmac('sha256', str_random(40), config('app.key'));
            \Cookie::queue(\Cookie::make('cart_token', $token, 30*24*60));
            $cart->token = $token;
        }*/
        $token = hash_hmac('sha256', str_random(40), config('app.key'));
        \Cookie::queue(\Cookie::make('cart_token', $token, 30*24*60));
        $cart->customer_id = \Auth::id();
        $cart->token = $token;
        $cart->is_active = 1;
        $cart->amount = $amount;
        $cart->save();
        return $cart;
    }


}