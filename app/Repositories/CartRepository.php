<?php

namespace App\Repositories;

use App\Models\CartItem;

class CartRepository
{
    public function getForUser($userId)
    {
        return CartItem::where('user_id', $userId)->with('product')->get();
    }

    public function updateOrCreate($userId, $productId, $quantity)
    {
        return CartItem::updateOrCreate(
            ['user_id' => $userId, 'product_id' => $productId],
            ['quantity' => $quantity]
        );
    }

    public function removeItem($userId, $cartItemId)
    {
        return CartItem::where('user_id', $userId)->where('id', $cartItemId)->delete();
    }
}
