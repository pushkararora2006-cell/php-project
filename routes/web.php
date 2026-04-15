<?php

use App\Http\Controllers\Admin\GrievanceController as AdminGrievanceController;
use App\Http\Controllers\GrievanceController;
use App\Http\Controllers\ProfileController;
use App\Models\Grievance;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = request()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->is_admin) {
        $total = Grievance::count();
        $pending = Grievance::where('status', 'Pending')->count();
        $inProgress = Grievance::where('status', 'In Progress')->count();
        $resolved = Grievance::where('status', 'Resolved')->count();
        $recent = Grievance::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('total', 'pending', 'inProgress', 'resolved', 'recent'));
    }

    $total = $user->grievances()->count();
    $pending = $user->grievances()->where('status', 'Pending')->count();
    $inProgress = $user->grievances()->where('status', 'In Progress')->count();
    $resolved = $user->grievances()->where('status', 'Resolved')->count();
    $recent = $user->grievances()->latest()->take(5)->get();

    return view('dashboard', compact('total', 'pending', 'inProgress', 'resolved', 'recent'));
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('grievances', GrievanceController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('grievances', [AdminGrievanceController::class, 'index'])->name('grievances.index');
        Route::get('grievances/{grievance}/edit', [AdminGrievanceController::class, 'edit'])->name('grievances.edit');
        Route::put('grievances/{grievance}', [AdminGrievanceController::class, 'update'])->name('grievances.update');
    });
});

require __DIR__.'/auth.php';
