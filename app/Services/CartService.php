<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderPlacedNotification;
use App\Repositories\CartRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CartService
{
    protected $repository;

    public function __construct(CartRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getCart($userId)
    {
        return \App\Models\CartItem::where('user_id', $userId)
            ->with('product')
            ->get();
    }

    public function addToCart($userId, $productId, $quantity)
    {
        $product = Product::findOrFail($productId);


        if ($product->stock < $quantity) {
            throw new \Exception(__('messages.insufficient_stock'));
        }

        return $this->repository->updateOrCreate($userId, $productId, $quantity);
    }

    public function applyCoupon($code, $cartTotal)
    {
        $coupon = Coupon::where('code', $code)
            ->where('is_active', true)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$coupon) {
            throw new \Exception(__('messages.coupon_invalid_or_expired'));
        }
        if ($cartTotal < $coupon->min_cart_value) {
            throw new \Exception(__('messages.min_order_value', ['value' => $coupon->min_cart_value]));
        }


        $discount = 0;
        if ($coupon->type == 'percent') {
            $discount = ($coupon->value / 100) * $cartTotal;
        } else {
            $discount = $coupon->value;
        }

        return [
            'coupon_code' => $coupon->code,
            'discount_amount' => $discount,
            'total_after_discount' => $cartTotal - $discount
        ];
    }



    public function calculateCartTotal($userId)
    {
        $items = CartItem::where('user_id', $userId)->with('product')->get();

        $total = 0;
        foreach ($items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        return $total;
    }


    public function checkout($userId, $address, $couponCode = null)
    {
        return DB::transaction(function () use ($userId, $address, $couponCode) {

            $cartItems = CartItem::where('user_id', $userId)->with('product')->get();
            if ($cartItems->isEmpty()) {
                throw new \Exception(__('messages.cart_empty'));
            }

            $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
            $discount = 0;
            $couponId = null;


            if ($couponCode) {
                $coupon = \App\Models\Coupon::where('code', $couponCode)
                    ->where('is_active', true)
                    ->first();

                if (!$coupon) {
                    throw new \Exception(__('messages.coupon_not_found'));
                }

                if ($coupon->expires_at && $coupon->expires_at->isPast()) {
                    throw new \Exception(__('messages.coupon_expired'));
                }

                if ($total < $coupon->min_cart_value) {
                    throw new \Exception(__('messages.min_cart_value', ['value' => $coupon->min_cart_value]));
                }

                $couponId = $coupon->id;
                if ($coupon->type === 'percent') {
                    $discount = ($total * $coupon->value) / 100;
                } else {
                    $discount = $coupon->value;
                }

                $coupon->increment('used_count');
            }

            $finalTotal = $total - $discount;

            $order = Order::create([
                'user_id'         => $userId,
                'total_amount'    => $finalTotal,
                'discount_amount' => $discount,
                'coupon_id'       => $couponId,
                'address'         => $address,
                'status'          => 'pending',
                'payment_status'  => 'unpaid'
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);
                $item->product->decrement('stock', $item->quantity);
            }


            CartItem::where('user_id', $userId)->delete();

            $user = User::find($userId);
            $user->notify(new OrderPlacedNotification($order));

            return $order->load('items');
        });
    }
}
