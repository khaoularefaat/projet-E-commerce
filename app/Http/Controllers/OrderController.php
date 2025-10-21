<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductColor;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
class OrderController extends Controller
{
public function index()
{
    $orders = Order::with('user.customer')->get();
    return view('orders.index', compact('orders'));
}

public function show($id)
{
    $order = Order::with('user.customer')->findOrFail($id);
    $orderItems = OrderItem::with('product.images')
        ->where('order_id', $order->id)
        ->get();

    return view('orders.show', compact('order', 'orderItems'));
}

public function destroy(Order $order)
{
    $order->delete();
    return to_route('orders.index')->with('success', 'Order deleted successfully!');
}

}
