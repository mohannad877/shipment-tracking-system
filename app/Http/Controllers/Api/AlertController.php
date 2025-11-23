<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::where('user_id', Auth::id())
            ->unread()
            ->latest()
            ->take(10)
            ->get();

        return response()->json($alerts);
    }

    public function unreadCount()
    {
        $count = Alert::where('user_id', Auth::id())
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }

    public function markAsRead($alertId)
    {
        $alert = Alert::where('user_id', Auth::id())
            ->where('id', $alertId)
            ->firstOrFail();

        $alert->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Alert::where('user_id', Auth::id())
            ->unread()
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
