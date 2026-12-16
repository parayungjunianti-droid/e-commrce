<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin() || $shipment->order->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin() || $shipment->order->user_id === $user->id;
    }

    public function simulate(User $user): bool
    {
        return $user->isAdmin();
    }
}
