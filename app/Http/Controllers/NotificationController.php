<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Ø¯ Ø®Ø¨Ø±ØªÛŒØ§ÙˆÙˆ ÚšÙˆØ¯Ù„
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    // Ø¯ Ø®Ø¨Ø±ØªÛŒØ§ Ù„ÙˆØ³ØªÙ„ Ø´ÙˆÛ Ù†ÚšÙ‡ Ú©ÙˆÙ„
    public function markAsRead($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return redirect()->route('notifications.index')
            ->with('success', 'Ø®Ø¨Ø±ØªÛŒØ§ ÙˆÙ„ÙˆØ³ØªÙ„ Ø´ÙˆÙ‡.');
    }
}

