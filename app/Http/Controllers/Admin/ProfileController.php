<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\ActivityLog;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = auth()->user();

        if ($request->isMethod('post')) {
            return $this->update($request);
        }

        return view('admin.profile', compact('user'));
    }

    protected function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'viloyat' => ['nullable', 'string', 'max:100'],
            'tuman' => ['nullable', 'string', 'max:100'],
            'yosh' => ['nullable', 'integer', 'min:0', 'max:150'],
            'tugilgan' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'profile_image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'in:0,1'],
        ]);

        $user->name = $data['name'];
        $user->surname = $data['surname'] ?? $user->surname;
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? $user->phone;
        $user->viloyat = $data['viloyat'] ?? $user->viloyat;
        $user->tuman = $data['tuman'] ?? $user->tuman;
        $user->yosh = $data['yosh'] ?? $user->yosh;
        $user->tugilgan = $data['tugilgan'] ?? $user->tugilgan;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        if ($request->has('remove_image') && $request->input('remove_image') == '1') {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
                $user->profile_image = null;
            }
        }

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $user->profile_image = $path;
        }

        $user->save();

        ActivityLog::yoz('profile', 'update', "Profil yangilandi: {$user->name}",
            "Email: {$user->email}" . ($user->phone ? ", Telefon: {$user->phone}" : ''), $user);

        return redirect()->route('admin.profile')->with('success', 'Profil ma`lumotlari yangilandi.');
    }
}