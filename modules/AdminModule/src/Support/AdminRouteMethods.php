<?php

namespace Appetiser\Admin\Support;

use Appetiser\Admin\Http\Controllers\Admin\AuthController;
use Appetiser\Admin\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;

class AdminRouteMethods
{
    /**
     * Register the typical authentication routes for an application.
     *
     * @param  array  $options
     * @return callable
     */
    public function adminAuth()
    {
        return function ($options = []) {
            /** @var Route $this */
            $this->group(['prefix' => 'admin'], function () use ($options) {
                /** @var Route|self $this */
                $authController = config('admin.controllers.auth') ?: AuthController::class;

                if ($options['login'] ?? true) {
                    $this->post('login', [$authController, 'login'])
                        ->name('admin.login');
                }

                if ($options['logout'] ?? true) {
                    $this->post('logout', [$authController, 'logout'])
                        ->name('admin.logout');
                }

                if ($options['check-email'] ?? true) {
                    $this->post('check-email', [$authController, 'checkEmail'])
                        ->name('admin.check-email');
                }

                if ($options['me'] ?? true) {
                    $this->get('me', [$authController, 'me'])
                        ->name('admin.me');
                }

                if ($options['profile'] ?? true) {
                    $this->profile();
                }
            });
        };
    }

    /**
     * Register the typical reset password routes for an application.
     *
     * @return callable
     */
    public function profile()
    {
        return function () {
            $controller = config('admin.controllers.profile') ?: ProfileController::class;

            /** @var Route $this */
            $this->apiResource('profile', $controller)
                ->middleware('auth:admin')
                ->only('index', 'update')
                ->parameters(['profile' => 'admin'])
                ->names([
                    'index' => 'admin.index',
                    'update' => 'admin.update',
                ]);
        };
    }
}
