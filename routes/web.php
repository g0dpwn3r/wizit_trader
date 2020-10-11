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

//Logic
Auth::routes(['verify' => true]);
//Get request
Route::get('/', 'HomeController@index');
Route::get('/register', 'RegisterController@index');
Route::get('/dashboard', 'DashboardController@index');
//Post requests
Route::post('/proclogin', 'LoginController@login');
Route::post('/procregister', 'RegisterController@register');
Route::post('/procregister/checkemail', 'RegisterController@checkemail');
Route::post('/procregister/checkpassword', 'RegisterController@checkpassword');
