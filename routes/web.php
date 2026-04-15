<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');
Route::view('/portfolio-details', 'portfolio-deals')->name('portfolio.details');
Route::view('/service-details', 'service-details')->name('service.details');

Route::post('/contact', function () {
    return response('OK', 200);
})->name('contact.submit');
