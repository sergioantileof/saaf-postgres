<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('ChatUser.{userId}', function(\App\Models\User $user, int $userId){
    return (int) $user->id === (int) $userId;
});