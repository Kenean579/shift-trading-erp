<?php

namespace App\Policies;

use App\Models\GoodsReceipt;
use App\Models\User;

class GoodsReceiptPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_goods_receipts');
    }

    public function view(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return $user->can('view_goods_receipts');
    }

    public function create(User $user): bool
    {
        return $user->can('create_goods_receipts');
    }

    public function update(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return $user->can('edit_goods_receipts');
    }

    public function delete(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return $user->can('delete_goods_receipts');
    }
}
