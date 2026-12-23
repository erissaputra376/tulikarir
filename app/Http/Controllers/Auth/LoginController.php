<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identitas' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identitas.required' => 'Isi username atau email.',
            'password.required' => 'Isi kata sandi.',
        ]);

        // Username atau email boleh dipakai untuk masuk
        $kolom = str_contains($data['identitas'], '@') ? 'email' : 'username';

        if (! Auth::attempt([$kolom => $data['identitas'], 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withInput($request->only('identitas'))
                ->withErrors(['identitas' => 'Username atau kata sandi salah.']);
        }

        $request->session()->regenerate();

        /** @var User $pengguna */
        $pengguna = Auth::user();

        return $pengguna->adalahAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('beranda'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk');
    }
}
