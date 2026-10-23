<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\NotificationRead;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->check() && auth()->user()->rol === 'admin') {
            return $this->admin($request);
        }

        return buildNotificationsPage($request, 'student.notifications', true, auth()->id(), true, auth()->id());
    }

    public function admin(Request $request)
    {
        return buildNotificationsPage($request, 'admin.notifications', true, null, true, null);
    }

    public function markRead(Request $request)
    {
        $request->validate([
            'key' => ['required', 'string', 'max:255'],
        ]);

        NotificationRead::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'notif_key' => $request->input('key'),
            ],
            [
                'read_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    public function markAllRead(Request $request)
    {
        $isAdmin = auth()->user() && auth()->user()->rol === 'admin';
        $freshRequest = new Request();

        $notifications = generateNotificationsList(
            $freshRequest,
            true,
            $isAdmin ? null : auth()->id(),
            true,
            $isAdmin ? null : auth()->id()
        );

        $existingKeys = NotificationRead::where('user_id', auth()->id())->pluck('notif_key')->all();

        foreach ($notifications as $notification) {
            if (in_array($notification['key'], $existingKeys, true)) {
                continue;
            }

            NotificationRead::firstOrCreate(
                [
                    'user_id' => auth()->id(),
                    'notif_key' => $notification['key'],
                ],
                [
                    'read_at' => now(),
                ]
            );
        }

        return response()->json(['success' => true]);
    }
}