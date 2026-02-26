<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController; 
use App\Http\Controllers\Admin\ContactsController; 
use App\Http\Controllers\Admin\BlogController; 
use App\Http\Controllers\User\career;
use App\Http\Controllers\Admin\ApplierController;
use App\Http\Controllers\User\BlogsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminAuth;
use App\Http\Controllers\Admin\DashboardController;


// frontend 
Route::get('/', function () {
    return view('frontend/pages/home');
})->name('home');

Route::get('/about', function () {
    return view('frontend/pages/about');
})->name('about');

Route::get('/courses', function () {
    return view('frontend/pages/courses');
})->name('courses');

Route::get('/career', function () {
    return view('frontend/pages/career');
})->name('career');

Route::get('/gallary', function () {
    return view('frontend/pages/gallary');
})->name('gallary');
Route::get('/gallary', [BlogsController::class, 'blogPage']) ->name('gallary');

Route::get('/contact', function () {
    return view('frontend/pages/contact');
})->name('contact');

Route::post('/contact', [PagesController::class ,'store'])->name('store.contact');

Route::post('/career/apply', [career::class, 'career'])
     ->name('career.apply');




//  admin 
Route::prefix('admin')->name('admin.')->group(function () {

    //Route::get('/dashboard', [DashboardController::class, 'index'])
    //->name('dashboard');

    // Blog page (GET)
    Route::get('/blog', [BlogController::class, 'index'])
        ->name('blog');

     // Blog store (POST)
    Route::post('/blog/store', [BlogController::class, 'blogstore'])     // store for store data 
        ->name('blog.store');



    Route::get('/contacts', [ContactsController::class, 'showContact'])
     ->name('show.contacts');

Route::delete('/contacts/{id}', [ContactsController::class, 'destroy'])
     ->name('contacts.destroy');


    Route::get('/applyadmin', [ApplierController::class, 'showAppliers'])->name('applier.applyadmin');

 Route::resource('students', StudentController::class);

    Route::get('get-course-fee/{id}', [StudentController::class, 'getCourseFee'])
        ->name('get.course.fee');

Route::resource('courses', CoursesController::class);

Route::resource('courses', CoursesController::class)->names([
    //   'index'   => 'admin.courses.index',
   // 'create'  => 'admin.courses.create',
   // 'store'   => 'admin.courses.store',
    //'edit'    => 'admin.courses.edit',
    //'update'  => 'admin.courses.update',
    //'destroy' => 'admin.courses.destroy',
]);

Route::resource('staff', StaffController::class);

// In routes/web.php or routes/admin.php

// Create User

// ================= LOGIN ROUTES =================

//Route::get('/check-session', function () {
  //  return session()->all();
Route::get('/login', [UserController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [UserController::class, 'login'])->name('login.submit');

Route::middleware('admin.auth')->group(function () {

 Route::resource('user', UserController::class);

    Route::get('/dashboard', [UserController::class, 'dashboard'])
         ->name('dashboard');

Route::get('/dashboard', [UserController::class, 'index'])
    ->name('dashboard');

        Route::get('/logout', [UserController::class, 'logout'])
            ->name('admin.logout');
   
   
});
});

