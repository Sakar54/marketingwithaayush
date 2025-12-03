<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Service;
use App\Models\Blog;
use App\Models\CaseStudy;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::get('/services', function () {
    return Service::where('is_active', true)->get();
});

Route::get('/blogs', function () {
    return Blog::where('is_published', true)->latest()->get();
});

Route::get('/case-studies', function () {
    return CaseStudy::latest()->get();
});


