<?php

namespace App\Http\Controllers;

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

        return view('student.profile', compact('user'));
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

        return redirect()->route('profile')->with('success', 'Profil ma`lumotlari yangilandi.');
    }

    public function updateMaktab(Request $request)
    {
        $request->validate([
            'maktab' => ['required', 'string', 'max:255'],
            'maktab_rasmi' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ], [
            'maktab.required' => 'Maktab nomini kiriting.',
            'maktab_rasmi.image' => 'Fayl rasm formatida bo\'lishi kerak.',
            'maktab_rasmi.max' => 'Rasm hajmi 2MB dan oshmasligi kerak.',
        ]);

        $user = auth()->user();
        $user->maktab = $request->maktab;

        if ($request->hasFile('maktab_rasmi')) {
            if ($user->maktab_rasmi) {
                Storage::disk('public')->delete($user->maktab_rasmi);
            }
            $user->maktab_rasmi = $request->file('maktab_rasmi')->store('maktab_rasmlari', 'public');
        }

        $user->save();

        ActivityLog::yoz('profile', 'update', "Maktab ma'lumoti yangilandi: {$user->name}",
            "Maktab: {$request->maktab}", $user);

        return redirect()->route('home')->with('success', 'Maktab ma\'lumotlari saqlandi.');
    }
}