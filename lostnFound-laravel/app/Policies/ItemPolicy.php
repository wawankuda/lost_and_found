<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    /**
     * Admin atau pemilik laporan dapat mengubah laporan.
     */
    public function update(User $user, Item $item): bool
    {
        return $user->isAdmin() || $item->user_id === $user->id;
    }

    /**
     * Admin atau pemilik laporan dapat menghapus laporan.
     */
    public function delete(User $user, Item $item): bool
    {
        return $user->isAdmin() || $item->user_id === $user->id;
    }

    /**
     * Admin atau pemilik laporan dapat menandai laporan selesai.
     */
    public function complete(User $user, Item $item): bool
    {
        return $user->isAdmin() || $item->user_id === $user->id;
    }
}
