<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MahasiswaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function index()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $loginType => $request->login,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status === 'nonactive') {
                Auth::logout();
                return back()->with('gagal', 'Akun Anda belum aktif. Silakan hubungi admin.');
            }

            if ($user->role == 'admin') {
                return redirect()->route('Admin.layout.home');
            } elseif ($user->role == 'dosen') {
                return redirect()->route('Dosen.layout.home');
            } elseif ($user->role == 'mahasiswa') {
                return redirect()->route('Mahasiswa.layout.home');
            }
        }

        return back()->with('gagal', 'Email/Username atau Password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function redirectToGoogle()
    {
        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google');

        return $driver->with([
            'prompt' => 'select_account'
        ])->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email = $googleUser->getEmail();

            if (!$email || !str_ends_with($email, '.stu@pnc.ac.id')) {
                return redirect()->route('login')->with('gagal', 'Gunakan email mahasiswa (.stu@pnc.ac.id).');
            }

            $user = User::where('email', $email)->first();

            if ($user) {
                if ($user->status === 'nonactive') {
                    return redirect()->route('login')->with('gagal', 'Akun Anda dinonaktifkan.');
                }

                Auth::login($user);

                if ($user->role === 'admin') {
                    return redirect()->route('Admin.layout.home');
                }
                if ($user->role === 'dosen') {
                    return redirect()->route('Dosen.layout.home');
                }

                return redirect()->route('Mahasiswa.layout.home');
            }

            $nim = explode('@', $email)[0];
            $dataMahasiswa = MahasiswaModel::where('nim', $nim)->first();

            if ($dataMahasiswa) {
                DB::beginTransaction();

                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $email,
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'mahasiswa',
                    'status' => 'active',
                    'gambar' => $googleUser->getAvatar(),
                    'mahasiswa_id' => $dataMahasiswa->id_mahasiswa,
                ]);

                $dataMahasiswa->update([
                    'user_id' => $newUser->id
                ]);

                DB::commit();

                Auth::login($newUser);
                return redirect()->route('Mahasiswa.layout.home');
            }

            return redirect()->route('login')->with('gagal', 'Akun dengan email tersebut tidak terdaftar sebagai mahasiswa (NIM: ' . $nim . '). Hubungi Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('login')->with('gagal', 'Gagal login Google: ' . $e->getMessage());
        }
    }


    public function showForgotPassword()
    {
        return view('Auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak ditemukan dalam sistem.',
        ]);


        DB::table('password_reset_tokens')->where('email', $request->email)->delete();


        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => Hash::make($token),
            'created_at' => now(),
        ]);

 
        $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($request->email));


        \Illuminate\Support\Facades\Log::info('Reset Password Link untuk ' . $request->email . ': ' . $resetUrl);

        return back()->with('success', 'Link reset password telah dikirim ke email Anda. Silakan cek inbox (atau lihat log aplikasi jika sedang development).');
    }

    public function showResetPassword(Request $request, $token)
    {
        $email = $request->query('email');

        if (!$email) {
            return redirect()->route('password.request')->with('error', 'Link tidak valid.');
        }

        return view('Auth.reset-password', compact('token', 'email'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'token'                 => 'required',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);


        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
            return back()->with('error', 'Token tidak valid atau sudah kedaluwarsa.');
        }


        if (now()->diffInMinutes($resetRecord->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->with('error', 'Link reset password sudah kedaluwarsa. Silakan minta link baru.');
        }


        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);


        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login dengan password baru.');
    }
}