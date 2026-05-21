<?php

namespace App\Providers;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;



class AppServiceProvider extends ServiceProvider
{

    protected $police = [
        \App\models\Photo::class => \App\Policies\PolicePhoto::class
    ];

    public function register(): void {}


    public function boot(): void
    {
        Gate::define('delete-photo', function (User $user, Photo $photo) {
            return $user->id === $photo->user_id;
        });
    }
}
