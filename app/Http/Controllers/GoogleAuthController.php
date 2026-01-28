<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
class GoogleAuthController extends Controller
{
    /**
     * Arahkan pengguna ke halaman autentikasi Google.
     */
    public function redirectToGoogle()
    {
        // Kita tidak perlu lagi 'access_type=offline' atau 'prompt=consent'
        // karena kita tidak sedang berburu refresh token.
        return Socialite::driver('google')
            ->scopes(['https://www.googleapis.com/auth/drive'])
            ->redirect();
    }

    /**
     * Tangani callback dari Google.
     * Logika ini disederhanakan: HANYA untuk login.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user(); 
        
            // Cari user berdasarkan email.
            // Jika tidak ada, buat user baru dengan password acak.
            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()], // Cari berdasarkan ini
                [ 
                    // Data ini HANYA dipakai jika user BARU
                    'name' => $googleUser->getName(),
                    'password' => bcrypt(Str::random(16)), 
                    // Kita tidak lagi menyimpan token di sini.
                ]
            );

            // Jika user sudah ada, tapi namanya ganti di Google, update namanya.
            if ($user->wasRecentlyCreated === false && $user->name !== $googleUser->getName()) {
                $user->name = $googleUser->getName();
                $user->save();
            }

            // Login user tersebut
            Auth::login($user, true); 

            // Arahkan ke dashboard
            return redirect()->route('dashboard');

            // ... (di dalam public function handleGoogleCallback)
            } catch (\Exception $e) {

                // KODE LAMA:
                // return redirect('/')->withErrors(['msg' => 'GAGAL LOGIN: ' . $e->getMessage()]);

                // ===============================================
                // KODE DEBUG BARU:
                // Hentikan semua eksekusi dan tampilkan error-nya
                dd('LOGIN GAGAL DI BLOK CATCH:', $e->getMessage(), $e);
                // ===============================================

            }
    }
}