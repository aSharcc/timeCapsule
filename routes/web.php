<?php

use App\Http\Controllers\CapsuleController;
use App\Http\Controllers\ProfileController;
use App\Models\Capsule;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route("login"); 
});

Route::get("/dashboard", [CapsuleController::class, "index"])->middleware(["auth", "verified"])->name("dashboard");


Route::post("/capsule/create", [CapsuleController::class, "store"])->middleware(["auth", "verified"]);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';