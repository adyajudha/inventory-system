<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function read(string $notification): RedirectResponse
    {
        auth()->user()->notifications()->whereKey($notification)->first()?->markAsRead();

        return back();
    }

    public function readAll(): RedirectResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
