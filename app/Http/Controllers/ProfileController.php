<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'string', 'min:6', 'different:password_lama'],
            'password_baru_confirmation' => ['required', 'same:password_baru'],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal :min karakter.',
            'password_baru.different' => 'Password baru harus berbeda dari password lama.',
            'password_baru_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
            'password_baru_confirmation.same' => 'Konfirmasi password baru tidak cocok dengan password baru.',
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password_baru);
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('password_success', 'Password berhasil diganti. Gunakan password baru saat login berikutnya.');
    }
}
