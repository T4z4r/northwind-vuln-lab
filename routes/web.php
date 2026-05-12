<?php

use App\Http\Controllers\NorthwindController;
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

Route::get('/', [NorthwindController::class, 'index'])->name('northwind.index');
Route::post('/products', [NorthwindController::class, 'storeProduct'])->name('northwind.products.store');
Route::put('/products/{product}', [NorthwindController::class, 'updateProduct'])->name('northwind.products.update');
Route::delete('/products/{product}', [NorthwindController::class, 'destroyProduct'])->name('northwind.products.destroy');
Route::post('/sql-console', [NorthwindController::class, 'runSqlConsole'])->name('northwind.sql-console');
Route::get('/products/{product}', [NorthwindController::class, 'showProduct'])->name('northwind.products.show');
Route::get('/orders/{order}', [NorthwindController::class, 'showOrder'])->name('northwind.orders.show');
Route::get('/customers/{customer}', [NorthwindController::class, 'showCustomer'])->name('northwind.customers.show');
