<?php

use Illuminate\Http\Request;
use App\ActivityLog;

/*
|--------------------------------------------------------------------------
| Bildirishnomalarni generatsiya qilish + o'qilgan/o'qilmagan holati
|--------------------------------------------------------------------------
*/

if (! function_exists('generateNotificationsList')) {
    function generateNotificationsList(Request $request, bool $includeBorrow = false, $borrowUserId = null, bool $includeSold = false, $soldUserId = null)
    {
        $search = trim((string) $request->input('search', ''));
        $type = $request->input('type', '');
        $date = trim((string) $request->input('date', ''));

        $query = \App\User::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('rol', 'like', "%{$search}%");
            });
        }

        if ($date !== '') {
            $query->where(function ($q) use ($date) {
                $q->whereDate('created_at', $date)
                  ->orWhereDate('last_active_at', $date);
            });
        }

        $users = $query->latest('created_at')->get();
        $notifications = collect();
        $onlineThreshold = now()->subMinutes(5);

        foreach ($users as $user) {
            if ($type !== 'login' && $type !== 'borrow' && $type !== 'sold') {
                $notifications->push([
                    'key' => 'register_' . $user->id,
                    'type' => 'register',
                    'title' => 'Yangi talaba ro\'yxatdan o\'tdi: ' . $user->name,
                    'message' => $user->email . ' | Role: ' . ucfirst($user->rol ?? 'student'),
                    'icon' => 'fa-user-plus',
                    'badge' => 'Yangi',
                    'time' => $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : null,
                    'date' => $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('d F, Y') : null,
                    'status' => 'Yangi',
                    'color' => 'success',
                    'user' => $user,
                    'sort_at' => $user->created_at,
                ]);
            }

            if ($type !== 'register' && $type !== 'borrow' && $type !== 'sold' && $user->last_active_at) {
                $isOnline = $user->last_active_at->greaterThanOrEqualTo($onlineThreshold);
                $notifications->push([
                    'key' => 'login_' . $user->id,
                    'type' => 'login',
                    'title' => 'Foydalanuvchi tizimga kirdi',
                    'message' => $user->name . ' (' . ucfirst($user->rol ?? 'student') . ') tizimga kirgan. Hozirgi holat: ' . ($isOnline ? 'Online' : 'Offline') . '.',
                    'icon' => 'fa-sign-in-alt',
                    'badge' => $isOnline ? 'Online' : 'Offline',
                    'time' => $user->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i'),
                    'date' => $user->last_active_at->timezone('Asia/Tashkent')->format('d F, Y'),
                    'status' => $isOnline ? 'Online' : 'Offline',
                    'color' => $isOnline ? 'primary' : 'secondary',
                    'user' => $user,
                    'sort_at' => $user->last_active_at,
                ]);
            }
        }

        if ($includeBorrow && $type !== 'register' && $type !== 'login' && $type !== 'sold') {
            $borrowQuery = \App\KitobArinda::with(['user', 'kitob'])->latest('berilgan_sana');

            if ($borrowUserId !== null) {
                $borrowQuery->where('user_id', $borrowUserId);
            }

            if ($search !== '') {
                $borrowQuery->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($date !== '') {
                $borrowQuery->whereDate('berilgan_sana', $date);
            }

            $borrowRecords = $borrowQuery->get();
            $bugun = now('Asia/Tashkent')->startOfDay();

            foreach ($borrowRecords as $record) {
                if (!$record->user || !$record->kitob) {
                    continue;
                }

                $kunSoni = null;
                if ($record->berilgan_sana && $record->qaytarish_muddati) {
                    $kunSoni = \Carbon\Carbon::parse($record->berilgan_sana)
                        ->startOfDay()
                        ->diffInDays(\Carbon\Carbon::parse($record->qaytarish_muddati)->startOfDay());
                }

                $isReturned = (bool) $record->qaytarilgan_sana;

                $qolganKun = null;
                if (!$isReturned && $record->qaytarish_muddati) {
                    $qolganKun = $bugun->diffInDays(\Carbon\Carbon::parse($record->qaytarish_muddati)->startOfDay(), false);
                }

                if ($isReturned) {
                    $badge = 'Qaytarilgan';
                    $color = 'secondary';
                    $holatMatni = '(Qaytarilgan)';
                } elseif ($qolganKun !== null && $qolganKun < 0) {
                    $badge = 'Muddati o\'tgan!';
                    $color = 'danger';
                    $holatMatni = 'Muddati ' . abs($qolganKun) . ' kun oldin tugagan — zudlik bilan qaytaring!';
                } elseif ($qolganKun !== null && $qolganKun === 0) {
                    $badge = 'Bugun oxirgi kun!';
                    $color = 'danger';
                    $holatMatni = 'Diqqat: bugun qaytarishning oxirgi kuni!';
                } elseif ($qolganKun !== null && $qolganKun === 1) {
                    $badge = '1 kun qoldi!';
                    $color = 'danger';
                    $holatMatni = 'Diqqat: qaytarishga 1 kun qoldi!';
                } else {
                    $badge = 'Arindada';
                    $color = 'warning';
                    $holatMatni = $qolganKun !== null ? ('Qaytarishga ' . $qolganKun . ' kun qoldi.') : '(Hali qaytarilmagan)';
                }

                $title = $borrowUserId !== null
                    ? '"' . $record->kitob->nomi . '" kitobini arindaga oldingiz'
                    : $record->user->name . ' kitob arindaga oldi: ' . $record->kitob->nomi;

                $message = $borrowUserId !== null
                    ? 'Siz "' . $record->kitob->nomi . '" kitobini'
                        . ($kunSoni !== null ? ' ' . $kunSoni . ' kunga' : '')
                        . ' arindaga oldingiz. ' . $holatMatni
                    : $record->user->name . ' "' . $record->kitob->nomi . '" kitobini'
                        . ($kunSoni !== null ? ' ' . $kunSoni . ' kunga' : '')
                        . ' arindaga oldi. ' . $holatMatni;

                $notifications->push([
                    'key' => 'borrow_' . $record->id,
                    'type' => 'borrow',
                    'title' => $title,
                    'message' => $message,
                    'icon' => 'fa-hand-holding',
                    'badge' => $badge,
                    'time' => $record->berilgan_sana ? \Carbon\Carbon::parse($record->berilgan_sana)->timezone('Asia/Tashkent')->format('Y-m-d H:i') : null,
                    'date' => $record->berilgan_sana ? \Carbon\Carbon::parse($record->berilgan_sana)->timezone('Asia/Tashkent')->format('d F, Y') : null,
                    'status' => $badge,
                    'color' => $color,
                    'user' => $record->user,
                    'kitob' => $record->kitob,
                    'kun_soni' => $kunSoni,
                    'qolgan_kun' => $qolganKun,
                    'is_returned' => $isReturned,
                    'qaytarish_muddati' => $record->qaytarish_muddati,
                    'sort_at' => $record->berilgan_sana,
                ]);
            }
        }

        if ($includeSold && $type !== 'register' && $type !== 'login' && $type !== 'borrow') {
            $soldQuery = \App\KitobSotuv::with(['user', 'kitob'])->latest('sotilgan_vaqt');

            if ($soldUserId !== null) {
                $soldQuery->where('user_id', $soldUserId);
            }

            if ($search !== '') {
                $soldQuery->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($date !== '') {
                $soldQuery->whereDate('sotilgan_vaqt', $date);
            }

            $soldRecords = $soldQuery->get();

            foreach ($soldRecords as $record) {
                if (!$record->user || !$record->kitob) {
                    continue;
                }

                $narxText = $record->narxi ? number_format($record->narxi, 0, '.', ' ') . " so'm" : '';

                $title = $soldUserId !== null
                    ? '"' . $record->kitob->nomi . '" kitobini sotib oldingiz'
                    : $record->user->name . ' kitob sotib oldi: ' . $record->kitob->nomi;

                $message = $soldUserId !== null
                    ? 'Siz "' . $record->kitob->nomi . '" kitobini' . ($narxText ? ' ' . $narxText . 'ga' : '') . ' sotib oldingiz.'
                    : $record->user->name . ' "' . $record->kitob->nomi . '" kitobini' . ($narxText ? ' ' . $narxText . 'ga' : '') . ' sotib oldi.';

                $notifications->push([
                    'key' => 'sold_' . $record->id,
                    'type' => 'sold',
                    'title' => $title,
                    'message' => $message,
                    'icon' => 'fa-shopping-cart',
                    'badge' => 'Sotib olingan',
                    'time' => $record->sotilgan_vaqt ? \Carbon\Carbon::parse($record->sotilgan_vaqt)->timezone('Asia/Tashkent')->format('Y-m-d H:i') : null,
                    'date' => $record->sotilgan_vaqt ? \Carbon\Carbon::parse($record->sotilgan_vaqt)->timezone('Asia/Tashkent')->format('d F, Y') : null,
                    'status' => 'Sotib olingan',
                    'color' => 'success',
                    'user' => $record->user,
                    'kitob' => $record->kitob,
                    'narxi' => $record->narxi,
                    'sotilgan_sana' => $record->sotilgan_vaqt,
                    'sort_at' => $record->sotilgan_vaqt,
                ]);
            }
        }

        return $notifications->sortByDesc('sort_at')->values();
    }
}

if (! function_exists('buildNotificationsPage')) {
    function buildNotificationsPage(Request $request, string $view = 'admin.notifications', bool $includeBorrow = false, $borrowUserId = null, bool $includeSold = false, $soldUserId = null)
    {
        $search = trim((string) $request->input('search', ''));
        $type = $request->input('type', '');
        $date = trim((string) $request->input('date', ''));
        $showAll = $request->boolean('show_all');

        $notifications = generateNotificationsList($request, $includeBorrow, $borrowUserId, $includeSold, $soldUserId);

        $currentUserId = auth()->id();
        $readKeys = $currentUserId
            ? \App\NotificationRead::where('user_id', $currentUserId)->pluck('notif_key')->all()
            : [];

        $notifications = $notifications->map(function ($notification) use ($readKeys) {
            $notification['is_read'] = in_array($notification['key'], $readKeys, true);
            return $notification;
        });

        $unreadCount = $notifications->where('is_read', false)->count();

        return view($view, compact('notifications', 'search', 'type', 'date', 'showAll', 'unreadCount'));
    }
}

if (! function_exists('countUnreadNotificationsForCurrentUser')) {
    function countUnreadNotificationsForCurrentUser()
    {
        if (! auth()->check()) {
            return 0;
        }

        $isAdmin = auth()->user()->rol === 'admin';
        $freshRequest = new Request();

        $notifications = generateNotificationsList(
            $freshRequest,
            true,
            $isAdmin ? null : auth()->id(),
            true,
            $isAdmin ? null : auth()->id()
        );

        $readKeys = \App\NotificationRead::where('user_id', auth()->id())->pluck('notif_key')->all();

        return $notifications->filter(function ($notification) use ($readKeys) {
            return ! in_array($notification['key'], $readKeys, true);
        })->count();
    }
}

/*
|--------------------------------------------------------------------------
| Fan fondi yordamchi funksiya
|--------------------------------------------------------------------------
*/

if (! function_exists('hisoblaFanQoldigi')) {
    function hisoblaFanQoldigi($sinf, $fanNomi, $umumiySoni)
    {
        $taqsimlangan = \App\FanTaqsimot::where('sinf', $sinf)
            ->where('fan_nomi', $fanNomi)
            ->sum('berilgan_soni');

        return max(0, $umumiySoni - $taqsimlangan);
    }
}