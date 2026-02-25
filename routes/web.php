<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\WizardController;
use App\Http\Controllers\GeneralController;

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


Route::get('/', [GeneralController::class, 'home'])->name('home');
Route::get('/home', function () { return redirect('/'); });
Route::get('/username', [GeneralController::class, 'create_username']);
Route::post('/new/feedback', [GeneralController::class, 'new_feedback']);
Route::get('/page/test', [GeneralController::class, 'test']);

Route::group([
    'middleware' => ['auth', 'isAdmin'],
    'prefix' => 'admin'
    ], function () {
        Route::get('/overview', [AdminController::class, 'overview']);
});

Route::group([
    'middleware' => ['auth'],
    'prefix' => 'dashboard'
    ], function () {
        Route::get('/overview', [DashboardController::class, 'overview']);
        Route::get('/analytics', [DashboardController::class, 'analytics']);
        Route::get('/config', [DashboardController::class, 'config']);
        Route::get('/edit/profile', [DashboardController::class, 'edit_profile']);
        Route::get('/edit/experience', [DashboardController::class, 'edit_experience']);
        Route::get('/edit/education', [DashboardController::class, 'edit_education']);
        Route::get('/edit/skill', [DashboardController::class, 'edit_skill']);
        Route::post('/add/education', [DashboardController::class, 'add_education']);
        Route::post('/add/work_history', [DashboardController::class, 'add_work_history']);
        Route::post('/add/experience', [DashboardController::class, 'add_experience']);
        Route::post('/add/skill', [DashboardController::class, 'add_skill']);
        Route::post('/update/profile', [DashboardController::class, 'update_profile']);
        Route::post('/update/background_layer', [DashboardController::class, 'update_background_layer']);
        Route::post('/update/cover_image', [WizardController::class, 'upload_cover_image']);
        Route::post('/update/social_media', [DashboardController::class, 'update_social_media']);
        Route::post('/update/education', [DashboardController::class, 'update_education']);
        Route::post('/update/work_history', [DashboardController::class, 'update_work_history']);
        Route::post('/update/experience', [DashboardController::class, 'update_experience']);
        Route::post('/update/skill', [DashboardController::class, 'update_skill']);
        Route::get('/delete/education/{education_id}', [DashboardController::class, 'delete_education']);
        Route::get('/delete/work_history/{wh_id}', [DashboardController::class, 'delete_work_history']);
        Route::get('/delete/experience/{exp_id}', [DashboardController::class, 'delete_experience']);
        Route::get('/delete/skill/{skill_id}', [DashboardController::class, 'delete_skill']);
        Route::get('/edit/portfolio', [PortfolioController::class, 'edit_portfolio']);
});
Route::post('/ajax/dashboard', [DashboardController::class, 'ajax_dashboard']);

Route::get('/portfolio/{portfolio_id}', [PortfolioController::class, 'show_portfolio']);
Route::post('/portfolio/add', [PortfolioController::class, 'add_portfolio']);
Route::post('/portfolio/update', [PortfolioController::class, 'update_portfolio']);
Route::get('/portfolio/delete/{portfolio_id}', [PortfolioController::class, 'delete_portfolio']);
Route::post('/ajax/portfolio', [PortfolioController::class, 'ajax_portfolio']);

Route::get('auth/google', [UsersController::class, 'google_login'])->name('google.login');
Route::get('auth/google/callback', [UsersController::class, 'google_callback'])->name('google.callback');
Route::post('auth/google/register', [UsersController::class, 'google_register']);
Route::post('/update_password', [UsersController::class, 'update_password']);
Route::post('/ajax/user', [UsersController::class, 'ajax_user']);

Route::get('/profile', [ProfilesController::class, 'profile'])->middleware(['auth','verified']);
Route::post('/update_profile', [ProfilesController::class, 'update_profile']);
Route::post('/ajax/profile', [ProfilesController::class, 'ajax_profile']);

Route::get('/wizard/profile', [WizardController::class, 'wizard_profile']);
Route::get('/wizard/education', [WizardController::class, 'wizard_education']);
Route::get('/wizard/education/delete/{education_id}', [WizardController::class, 'wizard_education_delete']);
Route::get('/wizard/experience', [WizardController::class, 'wizard_exp']);
Route::get('/wizard/wh/delete/{wh_id}', [WizardController::class, 'wizard_wh_delete']);
Route::get('/wizard/skill', [WizardController::class, 'wizard_skill']);
Route::get('/wizard/skill/delete/{skill_id}', [WizardController::class, 'wizard_skill_delete']);
Route::get('/wizard/config', [WizardController::class, 'wizard_config']);
Route::post('/upload/cover_image', [WizardController::class, 'upload_cover_image']);
Route::get('/wizard/finish', [WizardController::class, 'wizard_finish']);
Route::post('/upload/certif_training', [WizardController::class, 'new_certif_training']);
Route::post('/update/certif_training', [WizardController::class, 'update_certif_training']);
Route::get('/delete/certif_training/{certif_id}', [WizardController::class, 'delete_certif_training']);
Route::post('/upload/portfolio', [WizardController::class, 'new_portfolio']);
Route::post('/update/portfolio', [WizardController::class, 'update_portfolio']);
Route::get('/delete/portfolio/{portfolio_id}', [WizardController::class, 'delete_portfolio']);
Route::post('/ajax/cv', [WizardController::class, 'ajax_cv']);

Route::post('/new/feedback', [GeneralController::class, 'new_feedback']);
Route::get('/cv/{username}', [GeneralController::class, 'show']);

Auth::routes(['verify'=>true]);
// Auth::routes();
