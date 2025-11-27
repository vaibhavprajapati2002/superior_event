<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DemoController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', [DemoController::class, 'index_main'])->name('index_main');
Route::get('about', [DemoController::class, 'about'])->name('about');
Route::get('/services', [DemoController::class, 'services'])->name('services');
Route::get('/service-details/{id}', [DemoController::class, 'service_details'])->name('service-details');
Route::get('/gallery', [DemoController::class, 'gallery'])->name('gallery');
Route::get('/showgallery/{id}', [DemoController::class, 'showgallery'])->name('showgallery');
Route::get('/contact', [DemoController::class, 'contact'])->name('contact');
Route::get('/blog', [DemoController::class, 'blog'])->name('blog');
Route::get('/blog-details', [DemoController::class, 'blog_details'])->name('blog-details');
Route::post('savequery', [DemoController::class, 'savequery'])->name('savequery');
Route::get('/privacy-policy', [DemoController::class, 'privacy_policy'])->name('privacy-policy');


Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/manage-events', [HomeController::class, 'manage_events'])->name('manage-events');
Route::get('/manage-venues', [HomeController::class, 'manage_venues'])->name('manage-venues');
Route::get('/manage-services', [HomeController::class, 'manage_services'])->name('manage-services');
Route::get('/manage-gallery', [HomeController::class, 'manage_gallery'])->name('manage-gallery');
Route::get('/manage-blogs', [HomeController::class, 'manage_blogs'])->name('manage-blogs');
Route::get('/manage-query', [HomeController::class, 'manage_query'])->name('manage-query');
Route::get('/manage-video', [HomeController::class, 'manage_video'])->name('manage-video');

Route::post('saveevent', [HomeController::class, 'saveevent'])->name('saveevent');
Route::post('update-event/{id}', [HomeController::class, 'update_event'])->name('update-event');
Route::get('/delete-event', [HomeController::class, 'delete_event'])->name('delete-event');

Route::post('save-venue', [HomeController::class, 'save_venue'])->name('save-venue');
Route::post('update-venue/{id}', [HomeController::class, 'update_venue'])->name('update-venue');
Route::get('/delete-venue', [HomeController::class, 'delete_venue'])->name('delete-venue');

Route::post('save-service', [HomeController::class, 'save_service'])->name('save-service');
Route::post('update-service/{id}', [HomeController::class, 'update_service'])->name('update-service');
Route::get('/delete-service', [HomeController::class, 'delete_service'])->name('delete-service');

Route::post('save-gallery', [HomeController::class, 'save_gallery'])->name('save-gallery');
Route::post('update-gallery/{id}', [HomeController::class, 'update_gallery'])->name('update-gallery');
Route::get('/delete-gallery', [HomeController::class, 'delete_gallery'])->name('delete-gallery');

Route::post('save-blog', [HomeController::class, 'save_blog'])->name('save-blog');
Route::post('update-blog/{id}', [HomeController::class, 'update_blog'])->name('update-blog');
Route::get('/delete-blog', [HomeController::class, 'delete_blog'])->name('delete-blog');


Route::get('/delete-query', [HomeController::class, 'delete_query'])->name('delete-query');




Route::post('/save-video', [HomeController::class, 'save_video'])->name('save-video');

Route::post('/update-video/{id}', [HomeController::class, 'update_video'])->name('update-video');

Route::post('/delete-video', [HomeController::class, 'delete_video'])->name('delete-video');


