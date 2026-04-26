<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SchollController;
use App\Http\Controllers\EcommerceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', function () {
    return view('products');
});

Route::get('/test', function () {
   return 'welcome';
});

Route::get('/firstcode',[App\Http\Controllers\HomeController::class, 'first_code']);
Route::get('/show/{id}',[App\Http\Controllers\HomeController::class, 'show']);
Route::get('/products',[App\Http\Controllers\HomeController::class, 'products']);
Route::get('/studentinfo/{name}/{age}/{degree}',[App\Http\Controllers\SchollController::class, 'StudentInfo']);
Route::get('/items',[App\Http\Controllers\HomeController::class, 'items']);
Route::get('/studentdata/{ST_name}/{phone}/{bus_no}',[App\Http\Controllers\HomeController::class, 'student_data'])->name('student_data');
Route::get('/add/{num1}/{num2}',[App\Http\Controllers\HomeController::class, 'add'])->name('add');
Route::get('/print_data/{name}/{id}',[App\Http\Controllers\HomeController::class, 'print_data'])->name('print_data');
Route::get('/company',[App\Http\Controllers\HomeController::class, 'cmp'])->name('company');
Route::get('/my_depts',[App\Http\Controllers\HomeController::class, 'my_depts'])->name('depts');
Route::get('/list_car',[App\Http\Controllers\EcommerceController::class, 'List_Car'])->name('cars.index');
Route::get('/cars-list', [EcommerceController::class, 'List_Car'])->name('cars.index');
Route::get('/', function () {return '<h1>الصفحة الرئيسية</h1><a href="/cars-list">قائمة السيارات</a>';
});