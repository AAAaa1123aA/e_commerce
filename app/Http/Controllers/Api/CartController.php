<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request)
    {
        $cartItems = $this->cartService->getCart($request->user()->id);

        return response()->json([
            'success' => true,
            'data'    => $cartItems
        ], 200);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:500',
            'coupon_code' => 'nullable|string|exists:coupons,code',
        ]);

        try {
            $user = $request->user();

            $order = $this->cartService->checkout(
                $user->id,
                $request->address,
                $request->coupon_code,
            );

            return response()->json([
                'success' => true,
                'message' => __('messages.order_placed_successfully'),
                'order_id' => $order->id,
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }



    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        try {
            $cartItem = $this->cartService->addToCart(
                $request->user()->id,
                $request->product_id,
                $request->quantity
            );

            return response()->json([
                'success' => true,
                'message' => __('messages.added_to_cart'),
                'data'    => $cartItem
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
