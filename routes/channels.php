<?php

use Illuminate\Support\Facades\Broadcast;

// Private channel for per-user database notifications (Filament databaseNotifications).
// Filament broadcasts on App.Models.User.{id} when a new DB notification is stored.
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
