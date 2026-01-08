<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }

    public function boot(){
        $hour = Carbon::now()->hour;

    if ($hour >= 5 && $hour < 12) {
        $ucapan = "Selamat Pagi";
    } elseif ($hour >= 12 && $hour < 15) {
        $ucapan = "Selamat Siang";
    } elseif ($hour >= 15 && $hour < 18) {
        $ucapan = "Selamat Sore";
    } else {
        $ucapan = "Selamat Malam";
    }

    View::composer('*', function ($view) use ($ucapan) {
        $user = Auth::user();
        $unit = $user ? $user->unit : null;

        $view->with([
            'ucapan' => $ucapan,
            'unit' => $unit
        ]);
    });
    }

}
