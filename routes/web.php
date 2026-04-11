<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mading', function () {
    return view('pages.mading');
});

Route::get('/galeri', function () {
    return view('pages.galeri');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/jasa-website', function () {
    return view('pages.jasa-website');
});

Route::get('/dashboard', function () {
    return view('pages.user-dashboard');
});

Route::get('/notes', function () {
    return view('pages.notes');
});

Route::get('/planners', function () {
    return view('pages.planners');
});

Route::get('/login', function () {
    return view('pages.login');
});

Route::get('/register', function () {
    return view('pages.register');
});

Route::get('/mading-viewer', function () {
    return view('mading');
});

Route::get('/admin', function () {
    return view('pages.admin');
});

Route::get('/admin/mading-canvas', function () {
    return view('pages.admin-mading-canvas');
});

Route::get('/user/mading-canvas', function () {
    return view('pages.user-mading-canvas');
});
