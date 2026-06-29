<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (request()->getClientIp() === '127.0.0.1' || request()->getHost() === 'localhost') {
            $config = config('services.google');
            $config['guzzle'] = [
                'verify' => false,
            ];
            config(['services.google' => $config]);
        }

        View::composer('Mahasiswa.layout.template', function ($view) {
            $jumlahTugasBelumSelesai = 0;

            if (Auth::check()) {
                $mahasiswa = DB::table('mahasiswa')->where('user_id', Auth::id())->first();

                if ($mahasiswa) {
                    $jumlahTugasBelumSelesai = DB::table('tugas')
                        ->join('jadwal', 'tugas.id_jadwal', '=', 'jadwal.id_jadwal')
                        ->leftJoin('pengumpulan_tugas', function($join) use ($mahasiswa) {
                            $join->on('tugas.id_tugas', '=', 'pengumpulan_tugas.id_tugas')
                                 ->where('pengumpulan_tugas.id_mahasiswa', '=', $mahasiswa->id_mahasiswa);
                        })
                        ->where('jadwal.kelas', $mahasiswa->kelas)
                        ->whereNull('pengumpulan_tugas.status')
                        ->count();
                }
            }

            $view->with('jumlahTugasNotif', $jumlahTugasBelumSelesai);
        });
    }
}