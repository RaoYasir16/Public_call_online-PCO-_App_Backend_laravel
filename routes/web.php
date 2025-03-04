<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Website\WebsiteController::class, 'home'])->name('website.home');
Route::get('/about', [App\Http\Controllers\Website\WebsiteController::class, 'about'])->name('website.about');
Route::get('/privacy-policy', [App\Http\Controllers\Website\WebsiteController::class, 'privacyPolicy'])->name('website.privacy-policy');
Route::get('/terms-and-conditions', [App\Http\Controllers\Website\WebsiteController::class, 'termsAndConditions'])->name('website.terms-and-conditions');
Route::get('/contact', [App\Http\Controllers\Website\WebsiteController::class, 'contact'])->name('website.contact');
Route::post('/contact', [App\Http\Controllers\Website\WebsiteController::class, 'contactSubmit'])->name('website.contact');


Route::post('/auto-deploy', [App\Http\Controllers\DeploymentController::class, 'index']);
