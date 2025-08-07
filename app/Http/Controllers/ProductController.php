<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\product;
use App\Models\Cart;
use App\Models\order;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\DB;
class ProductController extends Controller
{
    function index(){
        $data= product::all();
        return view('product',['products'=>$data]);
    }
    function detail($id){
        $data =product::find($id);
        return view('detail',['product'=>$data]);
    }
    function search(Request $req){
        
        $data= product::
        where('name', 'like', '%'.$req->input('query').'%')
        ->get();
        return view('search',['products'=>$data]);
    }
    function addToCart(Request $req)
    {
        if($req->session()->has('user'))
        {
            $cart= new Cart;
            $cart->user_id=$req->session()->get('user')['id'];
            $cart->product_id=$req->product_id;
            $cart->save();
            return redirect('/');
        }
        else
        {
            return redirect('/login');
        }

    }
    function cartlist()
{
    $userId = Session::get('user')['id'];
    $products = DB::table('cart')
        ->join('products', 'cart.product_id', '=', 'products.id')
        ->where('cart.user_id', $userId)
        ->select('products.*', 'cart.id as cart_id')
        ->get();

    return view('cartlist', ['products' => $products]);
}
function removecart($id)
{
     cart::destroy($id);
    return redirect('cartlist');
}
function ordernow()
{
    $userId = Session::get('user')['id'];

    // Get total price
    $total = DB::table('cart')
        ->join('products', 'cart.product_id', '=', 'products.id')
        ->where('cart.user_id', $userId)
        ->sum('products.price');

    // Get cart items
    $products = DB::table('cart')
        ->join('products', 'cart.product_id', 'products.id')
        ->select('products.*', 'cart.id as cart_id')
        ->where('cart.user_id', $userId)
        ->get();

    // Pass both to the view
    return view('ordernow', ['products' => $products, 'total' => $total]);
}
function orderplace(Request $req)
{
    $userId = Session::get('user')['id'];
    $allCart=Cart::where('user_id',$userId)->get();
    foreach($allCart as $cart)
    {
        $order= new Order;
        $order->product_id=$cart['product_id'];
        $order->user_id=$cart['user_id'];
        $order->address="address";
        $order->status="pending";
        $order->payment_method=$req->payment;
        $order->payment_status="pending";
        $order->save();


    }
    Cart::where('user_id',$userId)->delete();
    return redirect('/');
   // return $req->input();
}
function myorder()
{
        $userId = Session::get('user')['id'];
   $orders= DB::table('orders')
        ->join('products', 'orders.product_id', '=', 'products.id')
        ->where('orders.user_id', $userId)
        ->get();


   return view('myorder', ['orders' => $orders]);
}

}
