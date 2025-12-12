<?php

namespace App\Policies;

use App\Models\StockRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StockRequestPolicy
{
public function approve(User $user)
{
    return $user->role === 'admin';
}

public function delete(User $user, StockRequest $request)
{
    return $user->role === 'admin' || $user->id === $request->request_by;
}

}
