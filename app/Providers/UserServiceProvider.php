<?php


namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use App\Services\UserService;


class UserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(UserService::class, function($app){
            $users = [
                [
                    'name' => 'Monkey D. Luffy',
                    'gender' => 'Male'
                ],
                [
                    'name' => 'Cat Burglar Nami',
                    'gender' => 'Female'
                ],
                [
                    'name' => 'Roronoa Zoro',
                    'gender' => 'Male'
                ],
                [
                    'name' => 'Nico Robin',
                    'gender' => 'Female'
                ]
            ];
            return new UserService($users);
        });
       
    }


    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
