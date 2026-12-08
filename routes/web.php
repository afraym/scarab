<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Shared-hosting friendly media (no storage:link required)
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media');

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/nile-cruises', [SiteController::class, 'nileCruises'])->name('nile');
Route::get('/cruise/{type}', [SiteController::class, 'cruise'])->name('cruise');
Route::get('/monuments', [SiteController::class, 'monuments'])->name('monuments');
Route::get('/monument/{monument:slug}', [SiteController::class, 'monument'])->name('monument');
Route::get('/itineraries', [SiteController::class, 'itineraries'])->name('itineraries');
Route::get('/itinerary/{itinerary:slug}', [SiteController::class, 'itinerary'])->name('itinerary');
Route::get('/desert-safari', [SiteController::class, 'desert'])->name('desert');
Route::get('/safari-activities', [SiteController::class, 'activities'])->name('activities');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/article/{post:slug}', [SiteController::class, 'article'])->name('article');
Route::get('/tour/{tour:slug}', [SiteController::class, 'tour'])->name('tour');
Route::get('/tour/{tour:slug}/book', [SiteController::class, 'tourBook'])->name('tour.book');
Route::post('/tour/{tour:slug}/book', [SiteController::class, 'tourBookStore'])->name('tour.book.store');
Route::get('/destination/{destination:slug}', [SiteController::class, 'destination'])->name('destination');
Route::get('/search', [SiteController::class, 'search'])->name('search');
Route::get('/booking', [SiteController::class, 'booking'])->name('booking');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'contactStore'])->name('contact.store');
