<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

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

Route::get('clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    dd('cleared');
});

Route::get('/', 'LoginController@index')->name('admin.login');
Route::get('/forget-password', 'LoginController@forgetPassword')->name('admin.forget-password');
Route::post('check-login', 'LoginController@authenticate')->name('admin.check-login');
Route::post('forget-password-process', 'LoginController@forgetPasswordProcess')->name('admin.verify-email');
Route::middleware(['auth:admin', 'web', 'verify.admin.device'])->group(function () {
    Route::get('logout', 'LoginController@logout')->name('admin.logout');
    Route::get('dashboard', 'DashboardController@index')->name('admin.dashboard');
    Route::get('profile', 'DashboardController@profile')->name('admin.profile');
    Route::middleware(['permission:4'])->group(function () {
        Route::group(['prefix' => 'users/'], function () {
            Route::get('/', 'UserController@index')->name('users.index');
            Route::middleware(['permission:1'])->group(function () {
                Route::get('create/', 'UserController@create')->name('users.create');
                Route::post('store/', 'UserController@store')->name('users.store');
                Route::get('edit/{id}', 'UserController@edit')->name('users.edit');
                Route::post('update/{id}', 'UserController@update')->name('users.update');
            });
            Route::get('paginate/', 'UserController@ajaxPaginate')->name('users.paginate');
            Route::get('drop/{id}', 'UserController@drop')->name('users.drop');
            Route::get('reset-login/{id}', 'UserController@resetLogin')->name('users.reset-login');
        });
    });

    Route::post('/profile', 'DashboardController@profile')->name('admin.profile');
    Route::post('/update-profile/{id}', 'DashboardController@updateProfile')->name('admin.update-profile');
    Route::group(['prefix' => 'visits/'], function () {

        Route::middleware(['permission:2'])->group(function () {
            Route::get('create/', 'VisitController@create')->name('visits.create');
            Route::post('store/', 'VisitController@store')->name('visits.store');
        });
        Route::middleware(['permission:3'])->group(function () {
            Route::get('edit/{id}', 'VisitController@edit')->name('visits.edit');
            Route::post('update/{id}', 'VisitController@update')->name('visits.update');
        });
        Route::get('/', 'VisitController@index')->name('visits.index');
        Route::get('/paginate', 'VisitController@ajaxPaginate')->name('visits.paginate');
        Route::get('/download', 'VisitController@downloadCSV')->name('visits.download');
    });
});
