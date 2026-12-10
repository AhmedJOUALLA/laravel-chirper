<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\ChirpController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;

Route::get("/", [ChirpController::class, "index"]);

Route::middleware("auth")->group(function () {
    Route::post("/chirps", [ChirpController::class, "store"]);
    Route::get("/chirps/{chirp}/edit", [ChirpController::class, "edit"]);
    Route::put("/chirps/{chirp}", [ChirpController::class, "update"]);
    Route::delete("/chirps/{chirp}", [ChirpController::class, "destroy"]);
    Route::post("/logout", Logout::class)->name("logout");
    Route::post("/chirps/{chirp}/like", LikeController::class)->name(
        "chirps.like",
    );
    Route::post("/chirps/{chirp}/comment", [
        CommentController::class,
        "store",
    ])->name("chirps.comment");
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get("/comments/{comment}/edit", [CommentController::class, 'edit'])->name('comments.edit');
    Route::put("/comments/{comment}", [CommentController::class, 'update'])->name('comments.update') ;

    Route::post('/comments/{comment}/like', CommentLikeController::class)->name('comments.like');
});

//Register ROUTES
Route::view("/register", "auth.register")
    ->middleware("guest")
    ->name("register");
//Le middleware guest empêche donc les utilisateurs déjà authentifiés d'accéder à cette page.
Route::post("/register", Register::class)->middleware("guest");

//LOGIN
Route::view("/login", "auth.login")->middleware("guest")->name("login");
Route::post("/login", Login::class)->middleware("guest");

// Route::resource('/chirps', ChirpController::class)
// ->only(['store', 'edit', 'update', 'destroy']) ;
