<?php
 
namespace App\Policies;
 
use App\Models\Parcel;
use App\Models\User;
 
class ParcelPolicy
{
    public function view(User $user, Parcel $parcel): bool
    {
        return $user->id === $parcel->user_id || $user->isAdmin();
    }
 
    public function update(User $user, Parcel $parcel): bool
    {
        return $user->id === $parcel->user_id || $user->isAdmin();
    }
}