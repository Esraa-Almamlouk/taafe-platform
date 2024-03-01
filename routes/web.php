<?php

use App\Http\Controllers\admin\FundraiserController as AdminFundraiserController;
use App\Http\Controllers\user\FundraiserController as UserFundraiserController;
use App\Http\Controllers\admin\PostController as AdminPostController;
use App\Http\Controllers\user\PostController as UserPostController;
use App\Http\Controllers\admin\PatientController;
use App\Http\Controllers\PatientRequestController;
use App\Http\Controllers\user\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Models\Fundraiser;
use App\Models\User;
use Illuminate\Support\Facades\Route;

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
// user pages

Route::get('/', function () {
    $fundraisers = Fundraiser::all();
    return view('user.home', compact('fundraisers'));
})->name('home');

Route::get('/about', function () {
    return view('user.about');
})->name('about');


Route::get('/registeration', function () {
    return view('user.register');
})->name('registeration');


//fundraisers routes
Route::get('/fundraisers', [UserFundraiserController::class, 'index'])->name('fundraisers.index');
Route::get('/fundraisers/{fundraiser}', [UserFundraiserController::class, 'show'])->name('fundraisers.show');

//posts routes
Route::get('/posts', [UserPostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [UserPostController::class, 'show'])->name('posts.show');

//patient request
Route::get('/requests/create',[PatientRequestController::class, 'create'])->name('requests.create');
Route::post('/requests',[PatientRequestController::class, 'store'])->name('requests.store');
Route::get('/requests/{patientRequest}',[PatientRequestController::class, 'show'])->name('admin.requests.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


//payment routes

Route::get('/payments/{fundraiser}', [PaymentController::class, 'index'])->name('payments.index');

Route::get('/payments/init/sadad/{fundraiser}', [PaymentController::class, 'viewSadad'])->name('payments.init.sadad');
Route::get('/payments/init/adfali/{fundraiser}', [PaymentController::class, 'viewAdfali'])->name('payments.init.adfali');
Route::post('/payments/initlization', [PaymentController::class, 'initPayment'])->name('payments.init');

Route::get('/payments/confirm/sadad', [PaymentController::class, 'confirmSadad'])->name('payments.confirm.sadad');
Route::get('/payments/confirm/adfali', [PaymentController::class, 'confirmAdfali'])->name('payments.confirm.adfali');
Route::post('/payments/confirmation', [PaymentController::class, 'confirmPayment'])->name('payments.confirm');

Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');




//admin pages

//dashboard
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

//patients routes
Route::resource('/dashboard/patients', PatientController::class);

//fundraisers routes
Route::get('/dashboard/fundraisers', [AdminFundraiserController::class, 'index'])->name('admin.fundraisers.index');
Route::get('/dashboard/fundraisers/create', [AdminFundraiserController::class, 'create'])->name('admin.fundraisers.create');
Route::post('/dashboard/fundraisers', [AdminFundraiserController::class, 'store'])->name('admin.fundraisers.store');
Route::get('/dashboard/fundraisers/{fundraiser}', [AdminFundraiserController::class, 'show'])->name('admin.fundraisers.show');
Route::get('/dashboard/fundraisers/{fundraiser}/edit', [AdminFundraiserController::class, 'edit'])->name('admin.fundraisers.edit');
Route::put('/dashboard/fundraisers/{fundraiser}', [AdminFundraiserController::class, 'update'])->name('admin.fundraisers.update');
Route::delete('/dashboard/fundraisers/{fundraiser}', [AdminFundraiserController::class, 'destroy'])->name('admin.fundraisers.destroy');

//requests routes
Route::get('/dashboard/requests', [PatientRequestController::class, 'index'])->name('admin.requests.index');

//Posts routes
Route::get('/dashboard/posts', [AdminPostController::class, 'index'])->name('admin.posts.index');
Route::get('/dashboard/posts/create', [AdminPostController::class, 'create'])->name('admin.posts.create');
Route::post('/dashboard/posts', [AdminPostController::class, 'store'])->name('admin.posts.store');
Route::get('/dashboard/posts/{post}', [AdminPostController::class, 'show'])->name('admin.posts.show');
Route::get('/dashboard/posts/{post}/edit', [AdminPostController::class, 'edit'])->name('admin.posts.edit');
Route::put('/dashboard/posts/{post}', [AdminPostController::class, 'update'])->name('admin.posts.update');
Route::delete('/dashboard/posts/{post}', [AdminPostController::class, 'destroy'])->name('admin.posts.destroy');


//users
Route::get('/dashboard/users',function(){
    $users = User::all();
    return view('admin.users', compact('users'));
})->name('admin.users.index');