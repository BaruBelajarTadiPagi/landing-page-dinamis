<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();

Route::controller(App\Http\Controllers\Frontend\FrontendController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/services', 'listService');
    Route::get('/abouts', 'listAbout');
    Route::get('/tentang', 'tentang');
    Route::get('/projects', 'listProject');
    Route::get('/letsTalks', 'letsTalk');
});

Route::prefix('/admin')->middleware('auth')->group(function() {
    

    Route::controller(App\Http\Controllers\Admin\ClientController::class)->group(function () {
        Route::get('client', 'index');
        Route::get('client/create', 'create');
        Route::post('client', 'store');
        Route::get('client/{client}/edit', 'edit');
        Route::put('client/{client}', 'update');
        Route::get('client/{client}/delete','destroy');
        
        Route::post('/client/update-image', 'updateImage');
        
        Route::get('/client-image/{client_image_id}/delete', 'destroyImage');

        Route::post('client/sortable', 'sortable');
    });

    Route::controller(App\Http\Controllers\Admin\Menu\BerandaController::class)->group(function () {
        Route::get('home', 'index');
        Route::get('home/create', 'create');
        Route::post('home', 'store');
        Route::get('home/{home}/edit', 'edit');
        Route::put('home/{home}', 'update');

        Route::post('/home/update-image', 'updateImage');
        
        Route::get('/home-image/{home_image_id}/delete', 'destroyImage');

        Route::get('/home-image/{home_image_id}/delete', 'destroyImage');
    });

    Route::get('/about', App\Livewire\Admin\Menu\About\Index::class);
    
    Route::controller(App\Http\Controllers\Admin\Menu\ProjectController::class)->group(function () {
        Route::get('project', 'index');
        Route::get('project/create', 'create');
        Route::post('project', 'store');
        Route::get('project/{project}/edit', 'edit');
        Route::put('project/{project}', 'update');
        Route::get('project/{project}/delete','destroy');
        
        Route::post('/project/update-image', 'updateImage');
        
        Route::get('/project-image/{project_image_id}/delete', 'destroyImage');

        Route::post('project/sortable', 'sortable');
    });
    // service
    Route::controller(App\Http\Controllers\Admin\Menu\ServiceController::class)->group(function () {
        Route::get('service', 'index');
        Route::get('service/create', 'create');
        Route::post('service', 'store');
        Route::get('service/{service}/edit', 'edit');
        Route::put('service/{service}', 'update');
        Route::get('service/{service}/delete','destroy');

        Route::get('/service-image/{service_image_id}/delete', 'destroyImage');

        Route::post('service/sortable', 'sortable');
    });

    Route::controller(App\Http\Controllers\Admin\Menu\SettingController::class)->group(function () {
        Route::get('setting', 'index');
        Route::get('setting/{setting}/edit', 'edit');
        Route::put('setting/{setting}', 'update');
    });
    Route::controller(App\Http\Controllers\Admin\Team\TeamController::class)->group(function () {
        Route::get('team', 'index');
        Route::get('team/create', 'create');
        Route::post('team', 'store');
        Route::get('team/{team}/edit', 'edit');
        Route::put('team/{team}', 'update');
        Route::get('team/{team_id}/delete','destroy');

        Route::get('/team-image/{team_image_id}/delete', 'destroyImage');
    });


});

