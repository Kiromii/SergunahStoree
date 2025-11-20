<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of the user's notifications.
     */
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // attempt to fetch notifications (works with Laravel's Notifiable trait)
        try {
            $notifications = $user->notifications()->latest()->get();
        } catch (\Exception $e) {
            $notifications = collect();
        }

        return view('notifications.index', [
            'notifications' => $notifications,
        ]);
    }
}
