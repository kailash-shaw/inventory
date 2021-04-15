<?php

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
/*
Route::get('/', function () {
    return view('welcome');
});
*/

Route::match(['get', 'post'], 'register', 'LoginController@register')->middleware('auth');
Route::get('login', 'LoginController@login')->name('login');
Route::match(['get', 'post'], 'forget-password', 'LoginController@forgetPassword')->name('forgetPassword');
Route::post('authenticate', 'LoginController@authenticate')->name('login');
Route::get('logout', 'LoginController@logout');


Route::get('/', function () {
    return view('theme.index');
});


Route::get('authenticate', function () {
    return redirect('login');
});


Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('adminDashboard');
    });

    Route::middleware(['auth', 'timeout'])->group(function () {

        Route::get('/dashboard', 'DashboardController@index')->name('adminDashboard');

        Route::prefix('category')->group(function () {
            Route::match(['get', 'post'], 'list', 'CategoryController@categoryList');
            Route::match(['get', 'post'], 'create', 'CategoryController@category');
            Route::match(['get', 'post'], 'edit/{id}', 'CategoryController@categoryEdit');
        });
        Route::prefix('sub-category')->group(function () {
            Route::match(['get', 'post'], 'list', 'SubCategoryController@subCategoryList');
            Route::match(['get', 'post'], 'create', 'SubCategoryController@subCategory');
            Route::match(['get', 'post'], 'edit/{id}', 'SubCategoryController@subCategoryEdit');
        });
    });
});

Route::prefix('client')->group(function () {

    Route::middleware(['auth'])->group(function () {
        Route::get('dashboard', 'DashboardController@index');

        Route::post('update-user-performance', 'DemoController@userPerformance')->name('updateUserPerformance');

        //        Route::prefix('demo')->group(function () {
        Route::match(['get', 'post'], '/{id?}', 'DemoController@slideData');
        //            Route::match(['get', 'post'], 'calculation', 'DemoController@calculation');


        //        });

        Route::get('form', function () {
            return view('forms');
        });
    });
});

Route::middleware(['auth'])->group(function () {
    Route::match(['get', 'post'], 'calculation', 'DemoController@calculation')->name('calculation');
    Route::get('result', 'DemoController@result1')->name('result');
    Route::get('formula-explanations', 'DemoController@formulaDetail')->name('formulaDetail');
});
