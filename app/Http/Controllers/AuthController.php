<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function loginSubmit(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = Pengguna::where('username', $credentials['username'])->first();

        if ($user) {
            // Check if password matches (handling both hash and plain text for existing data)
            $passwordMatches = false;
            
            // Check if stored password is a valid bcrypt hash (starts with $2y$)
            if (str_starts_with($user->password, '$2y$') && Hash::check($credentials['password'], $user->password)) {
                $passwordMatches = true;
            } elseif ($credentials['password'] === $user->password) {
                // If it was plain text, let's update it to a hash for security
                $user->password = Hash::make($credentials['password']);
                $user->save();
                $passwordMatches = true;
            }

            if ($passwordMatches) {
                Auth::login($user, $request->has('remember'));
                return redirect()->intended('/dashboard')->with('success', 'Selamat datang, ' . $user->name);
            }
        }

        return back()->withErrors([
            'login' => 'Username atau password salah.',
        ])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }

    public function register()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function registerSubmit(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:Pengguna,username',
            'password' => 'required|confirmed',
            'role' => 'required|in:Guru,Siswa',
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Pilih role terlebih dahulu.',
        ]);

        try {
            Pengguna::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'id_guru' => null,
                'id_siswa' => null,
            ]);

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (\Exception $e) {
            return back()->withErrors(['register' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }
}
