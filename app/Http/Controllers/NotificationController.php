<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->user($request);

        return view('notifications.index', [
            'notifications' => $user
                ? $user->notifications()->latest()->paginate(20)
                : Notification::query()->whereRaw('1 = 0')->paginate(20),
        ]);
    }

    public function read(Request $request, string $notification): RedirectResponse
    {
        $user = $this->user($request);
        $item = $user?->notifications()->whereKey($notification)->first();

        if ($item) {
            $item->markAsRead();
        }

        $url = $item?->data['url'] ?? route('notifications.index');

        return redirect($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $user = $this->user($request);
        $user?->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Notifications marked as read.');
    }

    private function user(Request $request): ?User
    {
        return $request->user() ?: User::first();
    }
}
