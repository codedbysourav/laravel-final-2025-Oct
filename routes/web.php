<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TestControllerTwo;
use App\Http\Controllers\ProductController; 
use App\Http\Controllers\CompanyController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/r1', function () {
    return view('sourav');
});

Route::get('/fun', [HomeController::class, 'fun']);


//Test Controller Routes



Route::prefix('/test')->group(function () {
    Route::get('/test-route1', [TestController::class, 'fun1']); //Basic Route
    Route::get('/test-route2/{name}/{id}', [TestController::class, 'fun2']); //Basic Route Parameter
    Route::get('/test-route3/{name?}', [TestController::class, 'fun3']); //Basic Route Optional Parameter
    Route::get('/test-route4', [TestController::class, 'fun4'])->name('testRoute4'); //Named Route
});


Route::get('/test-request', [TestControllerTwo::class, 'testTwo']);

//Product Routes
Route::get('/product/create', [ProductController::class, 'createView'])->name('product.create');
Route::post('/product/create', [ProductController::class, 'createProduct'])->name('product.store');
Route::get('/product/json', [ProductController::class, 'jsonResponse'])->name('product.json');
Route::get('/product/download', [ProductController::class, 'downloadPDFFile'])->name('product.download');
Route::get('/product/insert', [ProductController::class, 'insertProductData'])->name('product.insert');


//Company Routes
Route::get('/company/about', [CompanyController::class, 'about'])->name('company.about');


