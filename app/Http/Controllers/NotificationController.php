<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->id;
        $notifications = Notification::where('owner_id', $userId)->get();
        return view('dashboard.owner.notifications.list', compact('notifications'));
    }
}
