<?php

use Illuminate\Support\Facades\Broadcast;

// Default channel ng Laravel (iwanan mo ito)
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// ✅ Public channel muna para sa testing
Broadcast::channel('admin-notifications', function () {
    return true; 
});