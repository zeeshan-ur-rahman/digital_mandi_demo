<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function complaints()
    {
        $complaints = Complaint::where('user_id', auth()->id())->latest('complaint_id')->paginate(12);
        return view('feedback.complaints', compact('complaints'));
    }

    public function storeComplaint(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
        ]);
        Complaint::create($data + ['user_id' => $request->user()->user_id]);
        return back()->with('success', 'Your complaint has been submitted for review.');
    }

    public function createReview(Request $request)
    {
        $order = $this->eligibleOrder($request->integer('order_id'), $request->integer('product_id'));
        $item = $order->items->firstWhere('product_id', $request->integer('product_id'));
        if (Review::where('buyer_id', auth()->id())->where('order_id', $order->order_id)->where('product_id', $item->product_id)->exists()) {
            return redirect()->route('orders.index')->withErrors(['review' => 'You have already reviewed this product for this order.']);
        }
        return view('feedback.review', compact('order', 'item'));
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'integer'],
            'product_id' => ['required', 'integer'],
            'product_rating' => ['required', 'integer', 'between:1,5'],
            'seller_rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);
        $order = $this->eligibleOrder($data['order_id'], $data['product_id']);
        $item = $order->items->firstWhere('product_id', $data['product_id']);
        if (Review::where('buyer_id', auth()->id())->where('order_id', $order->order_id)->where('product_id', $item->product_id)->exists()) {
            return redirect()->route('orders.index')->withErrors(['review' => 'A review already exists for this product and order.']);
        }

        Review::create($data + [
            'buyer_id' => auth()->id(),
            'seller_id' => $item->product->farmerProfile->user_id,
        ]);
        return redirect()->route('orders.index')->with('success', 'Thank you. Your review has been saved.');
    }

    private function eligibleOrder(int $orderId, int $productId): Order
    {
        $order = Order::with('items.product.farmerProfile')
            ->where('order_id', $orderId)
            ->where('buyer_id', auth()->id())
            ->where('status', 'delivered')
            ->firstOrFail();
        abort_unless($order->items->contains('product_id', $productId), 403);
        return $order;
    }
}
