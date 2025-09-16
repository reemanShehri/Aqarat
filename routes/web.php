<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\ContactsController;
use App\Http\Controllers\PropertiesPageController;
use App\Http\Controllers\Admin\InquiriesController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\PropertiesController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Route::view('/contact', 'contact')->name('contact');
Route::view('/about', 'about')->name('about');


Route::resource('p', PropertyController::class)
    ->middleware(['auth']);


Route::resource('properties', PropertiesPageController::class)
    ->middleware(['auth']);



Route::resource('categories', CategoryController::class)->middleware(['auth']);

Route::post('/properties/{property}/inquire', [InquiryController::class, 'store'])->middleware('auth')->name('properties.inquire');

// Resource route for inquiries
Route::resource('inquiries', InquiryController::class);


Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');


// صفحة التواصل العامة
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// عرض الرسائل (مخصص للأدمن)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');
        // ->middleware('admin'); // رح نعمل ميدل وير admin بعد شوي
});


//

// Admin Dashboard route
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard home
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Users management
    Route::resource('users', UsersController::class);


        Route::resource('categories', CategoriesController::class);


    // Properties management
    Route::resource('properties', PropertiesController::class);

    // Inquiries management
    Route::resource('inquiries', InquiriesController::class);

    // You can add more resources like Contacts, etc.
    Route::resource('contacts', ContactsController::class);
});


//

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
