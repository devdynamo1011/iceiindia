<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoursesController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/about-us', function () {
    return view('about');
})->name('about');

// Route::get('/services', function () {
//     return view('services');
// })->name('services');

Route::get('/blog', function () {
    return view('blog');
})->name('blog');

Route::get('/courses', [CoursesController::class, 'index'])->name('courses');

Route::get('/course-detail', function () {
    return view('course_detail');
})->name('course_detail');

Route::get('/contact-us', function () {
    return view('contact');
})->name('contact');

Route::get('/our-staff', function () {
    return view('teachers');
})->name('our_staff');

// Route::get('/news', function () {
//     return view('news');
// })->name('news');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/testimonial', function () {
    return view('testimonial');
})->name('testimonial');