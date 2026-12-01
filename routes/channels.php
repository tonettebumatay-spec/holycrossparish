<?php

use Illuminate\Support\Facades\Broadcast;

// Default channel ng Laravel (iwanan mo ito)
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// ✅ DINAGDAG: Channel para sa Admin Notifications
Broadcast::channel('admin-notifications', function ($user) {
    // Papayagan lang pumasok kung ang role ng user ay 'admin'
    return $user->role === 'admin'; 
});