<?php

namespace App\Providers;

use App\Models\PindahJadwal;
use App\Models\Transaksi;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $jumlah = 0;

            if ($user) {
                $jumlah = $user->isAdmin()
                    ? Transaksi::where('status', 'Menunggu')->count() + PindahJadwal::menunggu()->count()
                    : $user->transaksis()->where('status', 'Menunggu')->count()
                        + $user->pindahJadwals()->where('status', 'Menunggu')->count();
            }

            $view->with('jumlahNotifikasi', $jumlah);
        });
    }
}
