<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event; 
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Spotify\SpotifyExtendSocialite;
//use SocialiteProviders\Discord\DiscordExtendSocialite;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            SocialiteWasCalled::class,
            [SpotifyExtendSocialite::class, 'handle'],
            //[DiscordExtendSocialite::class, 'handle']
        );

        // jajaja todo esto pq se me olvido instalarlo antes --- IGNORE ---
        $discordClass = 'SocialiteProviders\Discord\DiscordExtendSocialite';

        if (class_exists($discordClass)) {
            Event::listen(
                SocialiteWasCalled::class,
                [$discordClass, 'handle']
            );
        }
    }
}