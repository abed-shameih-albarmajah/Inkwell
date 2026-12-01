<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/posts');

Route::post('/language', function (\Illuminate\Http\Request $request) {
    $request->session()->put('locale', $request->input('locale') === 'ar' ? 'ar' : 'en');

    return redirect()->back();
})->name('language');

Route::resource('posts', PostController::class)->except(['show']); // Since we don't have show one post
