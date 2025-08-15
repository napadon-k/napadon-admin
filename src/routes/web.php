<?php

use Illuminate\Support\Facades\Route;
use Napadon\Admin\App\Livewire\Dashboard;
use Napadon\Admin\App\Livewire\Login;
use Napadon\Admin\App\Livewire\Organization;
use Napadon\Admin\App\Livewire\Permission;
use Napadon\Admin\App\Livewire\Profile;
use Napadon\Admin\App\Livewire\Role;
use Napadon\Admin\App\Livewire\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('login', Login::class)->name('login');

Route::middleware('auth.napadon-admin')->group(function() {
    Route::get('dashboard',     Dashboard::class    )->name('dashboard');
    Route::get('profile',       Profile::class      )->name('profile');
    Route::get('organization',  Organization::class )->name('organization');
    Route::get('permission',    Permission::class   )->name('permission');
    Route::get('role',          Role::class         )->name('role');
    Route::get('user',          User::class         )->name('user');
});

