<?php

namespace App\Policies;

use App\Models\Anfrage;
use App\Models\User;

class AnfragePolicy
{
    public function view(User $user, Anfrage $anfrage): bool
    {
        return $anfrage->user_id === $user->id;
    }

    public function update(User $user, Anfrage $anfrage): bool
    {
        return $anfrage->user_id === $user->id;
    }
}
