<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

//================code tambahan

    use App\Http\Controllers\ContactController;
    use App\Http\Controllers\Admin\ContactController as AdminContactController;
    use App\Http\Controllers\Admin\DashboardController;



//=================



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//================================================================== code tambahan
    // Route::prefix('admin')
    // ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    // ->group(function () {

    //     //Route::get('/dashboard', [AdminContactController::class, 'dashboard']);
    //     Route::get('/contacts', [AdminContactController::class, 'index']);
    //     Route::delete('/contacts/{id}', [AdminContactController::class, 'destroy']);
    //     Route::get('/contacts/export', [AdminContactController::class, 'export']);

    // });

    Route::prefix('admin')
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->group(function () {
        
        // Dashboard berdiri sendiri
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Group khusus Contacts
        Route::prefix('contacts')->group(function () {
            Route::get('/', [AdminContactController::class, 'index'])->name('admin.contacts.index');
            Route::delete('/{id}', [AdminContactController::class, 'destroy'])->name('admin.contacts.destroy');
            Route::get('/export', [AdminContactController::class, 'export'])->name('admin.contacts.export');
            Route::put('/{id}', [AdminContactController::class, 'updateApi']);
        });

    });


    Route::get('/', function () {
    return view('home');
    });

    Route::get('/about', function () {
        return view('about');
    });

    Route::get('/services', function () {
        return view('services');
    });

    Route::get('/contact', function () {
        return view('contact');
    });

    // Route::get('/admin/dashboard', function () {
    //     return view('admin/dashboard');
    // })->middleware(['auth', 'verified'])->name('dashboard');

    

    Route::post('/contact', [ContactController::class, 'store']);


    


//==================================================================


require __DIR__.'/auth.php';
