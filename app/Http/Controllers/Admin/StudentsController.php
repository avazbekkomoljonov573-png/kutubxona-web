<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\ActivityLog;
use App\User;

class StudentsController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        $search = trim((string) $request->input('search', ''));
        $registeredAt = trim((string) $request->input('registered_at', ''));
        $activeAt = trim((string) $request->input('active_at', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($registeredAt !== '') {
            $query->whereDate('created_at', $registeredAt);
        }

        if ($activeAt !== '') {
            $query->whereDate('last_active_at', $activeAt);
        }

        $students = $query->latest()->paginate(5)->appends($request->query());
        $totalUsers = User::count();
        $onlineThreshold = now()->subMinutes(5);
        $onlineCount = User::whereNotNull('last_active_at')->where('last_active_at', '>=', $onlineThreshold)->count();
        $offlineCount = max(0, $totalUsers - $onlineCount);

        return view('admin.students', compact('students', 'search', 'registeredAt', 'activeAt', 'totalUsers', 'onlineCount', 'offlineCount'));
    }

    public function export(Request $request)
    {
        $query = User::query();
        $search = trim((string) $request->input('search', ''));
        $registeredAt = trim((string) $request->input('registered_at', ''));
        $activeAt = trim((string) $request->input('active_at', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($registeredAt !== '') {
            $query->whereDate('created_at', $registeredAt);
        }

        if ($activeAt !== '') {
            $query->whereDate('last_active_at', $activeAt);
        }

        $users = $query->latest()->get();
        $filename = 'foydalanuvchilar-' . now()->format('Y-m-d-H-i-s') . '.csv';
        $onlineThreshold = now()->subMinutes(5);

        $callback = function () use ($users, $onlineThreshold) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Ism', 'Email', 'Role', 'Holat', 'Ro‘yxatdan o‘tgan', 'So‘nggi faollik']);

            foreach ($users as $user) {
                $status = $user->last_active_at && $user->last_active_at->greaterThanOrEqualTo($onlineThreshold) ? 'Online' : 'Offline';
                $registeredUz = $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '';
                $activeUz = $user->last_active_at ? $user->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '';

                fputcsv($handle, [
                    $user->id,
                    $user->name,
                    $user->email,
                    ucfirst($user->rol ?? 'student'),
                    $status,
                    $registeredUz,
                    $activeUz,
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'rol'      => ['required', 'in:student,admin'],
        ], [
            'name.required'      => 'Ismni kiriting.',
            'email.required'     => 'Emailni kiriting.',
            'email.email'        => "Email noto'g'ri formatda.",
            'email.unique'       => "Bu email allaqachon ro'yxatdan o'tgan.",
            'password.required'  => 'Parolni kiriting.',
            'password.min'       => 'Parol kamida 6 ta belgidan iborat bo\'lishi kerak.',
            'password.confirmed' => 'Parollar bir xil emas.',
            'rol.required'       => 'Rolni tanlang.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'rol'      => $validated['rol'],
        ]);

        ActivityLog::yoz('student', 'create', "Yangi foydalanuvchi qo'shildi: {$user->name}",
            "Email: {$user->email}, Rol: " . ucfirst($user->rol), $user);

        return redirect()->route('admin.students')->with('success', "Foydalanuvchi muvaffaqiyatli qo'shildi.");
    }

    public function destroy(User $student)
    {
        ActivityLog::yoz('student', 'delete', "O'quvchi o'chirildi: {$student->name}",
            "Email: {$student->email}, Rol: " . ucfirst($student->rol ?? 'student')
            . ($student->phone ? ", Telefon: {$student->phone}" : ''), $student);

        $student->delete();

        return redirect()->route('admin.students')->with('success', "O'quvchi muvaffaqiyatli o'chirildi.");
    }
}