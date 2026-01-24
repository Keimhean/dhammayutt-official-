<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

// Authentication Routes
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function () {
    // Handle login logic here
    return redirect('/');
})->name('login.submit');

Route::get('/register', function () {
    return view('signup');
})->name('register');

Route::post('/register', function () {
    // Handle registration logic here
    return redirect('/login');
})->name('register.submit');

Route::get('/password/reset', function () {
    return view('auth.passwords.reset');
})->name('password.request');

Route::post('/password/email', function () {
    // Handle password reset email logic here
    return back();
})->name('password.email');

// Contact Routes
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact/send', function () {
    // Handle contact form submission here
    // For now, just redirect back with a success message
    return back()->with('success', 'Thank you for your message! We\'ll get back to you soon.');
})->name('contact.send');

// History Route
Route::get('/history', function () {
    return view('history');
})->name('history');

// Legacy routes (keep for backward compatibility)
Route::get('/signup', function () {
    return view('signup');
});
