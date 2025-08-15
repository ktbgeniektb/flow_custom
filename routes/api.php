<?php

use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::get("/health", fn () => response()->json(["ok" => true]));
    Route::get("/projects", fn () => response()->json([
        "ok" => true,
        "ts" => now()->toIso8601String(),
    ]));
});
