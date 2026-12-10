<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as AturanSandi;

/**
 * Mengurus masuk (login), daftar, keluar, dan lupa kata sandi.
 */
class AuthController extends Controller
{
    // ---------------- MASUK ----------------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [], ['password' => 'kata sandi']);

        // Auth::attempt mencocokkan email + kata sandi; parameter kedua = "Ingat saya"
        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('anak.index'));
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    // ---------------- DAFTAR ----------------
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'jabatan' => ['nullable', 'string', 'max:60'],
            'instansi' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', AturanSandi::min(8)],
        ], [], ['name' => 'nama', 'password' => 'kata sandi']);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'jabatan' => $data['jabatan'] ?: 'Petugas kesehatan',
            'instansi' => $data['instansi'] ?: 'Puskesmas / Posyandu',
            'password' => $data['password'], // otomatis di-hash oleh model User
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('anak.index')->with('sukses', 'Akun berhasil dibuat. Selamat datang!');
    }

    // ---------------- KELUAR ----------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // ---------------- LUPA KATA SANDI ----------------
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        // Laravel mengirim email berisi tautan reset (lihat MAIL_MAILER di file .env)
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('sukses', 'Tautan reset kata sandi telah dikirim ke email Anda.')
            : back()->withErrors(['email' => 'Email tidak terdaftar.']);
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', AturanSandi::min(8)],
        ], [], ['password' => 'kata sandi']);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('sukses', 'Kata sandi berhasil diubah. Silakan masuk.')
            : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
    }
}
