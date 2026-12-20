<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Content pages
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/leadership', 'pages.leadership')->name('leadership');
Route::view('/capacity', 'pages.capacity')->name('capacity');
Route::view('/work', 'pages.work')->name('work');
Route::view('/pricing', 'pages.pricing')->name('pricing');
Route::view('/legal', 'pages.legal')->name('legal');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/accessibility', 'pages.accessibility')->name('accessibility');
Route::view('/sitemap', 'pages.sitemap')->name('sitemap');

// Forms: show the page, and accept submissions (rate-limited to slow down spam)
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')->name('contact.store');

Route::view('/internship', 'pages.internship')->name('internship');
Route::post('/internship', [InternshipController::class, 'store'])
    ->middleware('throttle:5,1')->name('internship.store');

// For search engines
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap.xml');
