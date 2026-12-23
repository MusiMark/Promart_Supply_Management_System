<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Functions\Randomizer;
use App\Models\Order;
use App\Models\OrderItems;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()
            ->withSum('items as items_count', 'quantity')
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 404);

        $items = $order->items()->with('product.subCategory')->get();

        return view('customer.orders.show', compact('order', 'items'));
    }

    public function cancelOrder(string $id)
    {   

        $order = Auth::user()->orders()->findOrFail($id);
        
        if(in_array($order->status, ['pending', 'processing'], true)){
            $order->update([
                'status' => 'cancelled',
            ]);

            return back()->with('toast', [
                'type' => 'success',
                'message' => 'Order canceled!'
            ]);
        }
        return back()->with('toast', [
            'type' => 'error',
            'message' => 'Only Pending & Processing orders can be cancelled!'
        ]);
    }

    public function reOrder(string $id)
    {
        $order = Auth::user()->orders()->findOrFail($id);

        if(!in_array($order->status, ['pending', 'processing'], true)){

            $id = DB::transaction( function () use ($order){
                $newOrder = $order->replicate();
                $newOrder->status = 'pending';
                $newOrder->id = Randomizer::generateID('ORD');
                $newOrder->save();
                
                foreach ($order->items as $item) {
                    $newOrder->items()->create([
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->price, 
                    ]);
                }

                return $newOrder->id;
            });

            return back()->with('toast', [
                'type' => 'success',
                'message' => "Order {$id} recreated"
            ]);            
        }

        return back()->with('toast', [
            'type' => 'error',
            'message' => 'Error reordering!'
        ]);

    }

    public function confirmation(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 404);

        $items = $order->items()->with('product.subCategory')->get();

        return view('customer.orders.confirmation', compact('order', 'items'));
    }
}