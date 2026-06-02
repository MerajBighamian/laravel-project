<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Admin\Dashboard;
use App\Models\Course;
use App\Livewire\Frontend\Landing;
use App\Http\Controllers\TelegramWebhookController;




Route::middleware('guest')->group(function () {

// Auth Routes (with guest middleware)
    Route::get('/admin/login', App\Livewire\Auth\AdminLogin::class)->name('admin.login');
    Route::get('/', Landing::class)->name('frontend.home');
    Route::get('/course/{course}', App\Livewire\Frontend\Course::class)->name('course.show.public');
    Route::get('/login', App\Livewire\Auth\UserLogin::class)->name('user.login');

});





Route::match(['get', 'post'], '/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('web');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    
    // Users Routes
    Route::get('users', \App\Livewire\Admin\Users\Index::class)->name('users.index');
    Route::get('users/create', \App\Livewire\Admin\Users\Create::class)->name('users.create');
    Route::get('users/{user}/edit', \App\Livewire\Admin\Users\Edit::class)->name('users.edit');
    
    // Courses Routes
    Route::get('courses', \App\Livewire\Admin\Courses\Index::class)->name('courses.index');
    Route::get('courses/create', \App\Livewire\Admin\Courses\Create::class)->name('courses.create');
    Route::get('courses/{course}/edit', \App\Livewire\Admin\Courses\Edit::class)->name('courses.edit');
    
    // Lessons Routes
    Route::get('lessons', \App\Livewire\Admin\Lessons\Index::class)->name('lessons.index');
    Route::get('lessons/create', \App\Livewire\Admin\Lessons\Create::class)->name('lessons.create');
    Route::get('lessons/{lesson}/edit', \App\Livewire\Admin\Lessons\Edit::class)->name('lessons.edit');
    
    // Course Access Routes
    Route::get('course-access', \App\Livewire\Admin\CourseAccess\Index::class)->name('course-access.index');
    Route::get('course-access/create', \App\Livewire\Admin\CourseAccess\Create::class)->name('course-access.create');
    
    // Orders Routes
    Route::get('orders', \App\Livewire\Admin\Orders\Index::class)->name('orders.index');
    
    Route::get('reports', \App\Livewire\Admin\Reports::class)->name('reports');
    Route::get('settings', \App\Livewire\Admin\Settings::class)->name('settings');
});

// User Routes
Route::prefix('user')->name('user.')->middleware('user')->group(function () {
    Route::get('dashboard', \App\Livewire\User\Dashboard::class)->name('dashboard');
    Route::get('profile', \App\Livewire\User\Profile::class)->name('profile');
    Route::get('course/{courseId}', \App\Livewire\User\CourseShow::class)->name('course.show');
});


Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

// Telegram Webhook
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle'])->name('telegram.webhook');