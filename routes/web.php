<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\ProgramIntakeController;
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

// Program-specific intake is tied to a server-bound, active program.
Route::get('/programs/{program:slug}/contact', [ProgramIntakeController::class, 'contact'])->name('program.contact');
Route::post('/programs/{program:slug}/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('program.contact.store');
Route::get('/programs/{program:slug}/internship', [ProgramIntakeController::class, 'internship'])->name('program.internship');
Route::post('/programs/{program:slug}/internship', [InternshipController::class, 'store'])->middleware('throttle:5,1')->name('program.internship.store');

// For search engines
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap.xml');

// Staff backend. Reached from the crab in the footer; Microsoft sign-in keeps it private.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
        Route::get('/auth/redirect', [Admin\AuthController::class, 'redirect'])->name('auth.redirect');
        Route::get('/auth/callback', [Admin\AuthController::class, 'callback'])->name('auth.callback');
        Route::post('/dev-login', [Admin\AuthController::class, 'devLogin'])->name('dev-login');
    });

    Route::middleware(['auth', 'staff'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\InboxController::class, 'index'])->name('inbox');
        Route::get('/conversations/{conversation}', [Admin\ConversationController::class, 'show'])->name('conversations.show');
        Route::post('/conversations/{conversation}/reply', [Admin\ConversationController::class, 'reply'])->name('conversations.reply');
        Route::post('/conversations/{conversation}/notes', [Admin\ConversationController::class, 'note'])->name('conversations.note');
        Route::patch('/conversations/{conversation}', [Admin\ConversationController::class, 'update'])->name('conversations.update');
        Route::patch('/conversations/{conversation}/disposition', [Admin\ConversationController::class, 'disposition'])->name('conversations.disposition');
        Route::post('/conversations/{conversation}/notification-review', [Admin\ConversationController::class, 'reviewNotification'])->name('conversations.notification-review');
        Route::delete('/conversations/{conversation}', [Admin\ConversationController::class, 'destroy'])->name('conversations.destroy');
        Route::post('/conversations/{conversation}/save-person', [Admin\ConversationController::class, 'savePerson'])->name('conversations.save-person');
        Route::get('/people', [Admin\PeopleController::class, 'index'])->name('people');
        Route::get('/people/export', [Admin\PeopleController::class, 'export'])->name('people.export');
        Route::get('/people/{person}/email', [Admin\PeopleController::class, 'compose'])->name('people.compose');
        Route::post('/people/{person}/email', [Admin\PeopleController::class, 'sendEmail'])->name('people.send-email');
        Route::patch('/people/{person}', [Admin\PeopleController::class, 'update'])->name('people.update');
        Route::view('/templates', 'admin.templates')->name('templates');
        Route::get('/programs', [Admin\ProgramController::class, 'index'])->name('programs');
        Route::post('/programs', [Admin\ProgramController::class, 'store'])->name('programs.store');
        Route::patch('/programs/{program}', [Admin\ProgramController::class, 'update'])->name('programs.update');
        Route::get('/audit', [Admin\ProgramController::class, 'auditLog'])->name('audit');
    });
});
