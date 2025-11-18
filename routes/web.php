<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return redirect('/customers');
});

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.all');
Route::get('/customers/aftersortgender', [CustomerController::class, 'indexGender'])->name('customers.aftersortgender');
Route::get('/customers/afterfilterbirthday', [CustomerController::class, 'indexBirthday'])->name('customers.afterfilterbirthday');
Route::get('/customers/afterfilterandsort', [CustomerController::class, 'indexall'])->name('customers.afterfilterandsort');
