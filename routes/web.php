<?php

use App\Http\Controllers\CapsuleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route("capsules.index") : redirect()->route("login");
});

Route::middleware('auth')->group(function () {
    Route::get("/capsule", [CapsuleController::class, "index"])->name("capsules.index");
    Route::post("/capsule/create", [CapsuleController::class, "store"])->name("capsules.store");
    Route::get("/capsule/invite/{invite_token}", [CapsuleController::class, "viewInvite"])->name("capsules.viewInvite");
    Route::post("/capsule/{capsule}/unlock", [CapsuleController::class, "unlock"])->name("capsules.unlock");
    Route::get("/capsule/{capsule}/view", [CapsuleController::class, "view"])->name("capsules.view");
    Route::get("/capsule/{capsule}/attachments/{attachment}", [CapsuleController::class, "getAttachment"])->name("capsules.getAttachment");
    Route::post("/capsule/{capsule}/invite", [CapsuleController::class, "makeInvite"])->name("capsules.makeInvite");
    Route::post("/capsule/{capsule}/invite/decline", [CapsuleController::class, "declineInvite"])->name("capsules.declineInvite");
    Route::post("/capsule/{capsule}/invite/accept/", [CapsuleController::class, "acceptInvite"])->name("capsules.acceptInvite");
    Route::post("/capsule/{capsule}/entries", [CapsuleController::class, "createEntry"])->name("capsules.createEntry");
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';