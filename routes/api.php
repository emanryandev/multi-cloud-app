<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoursesController;


Route::apiResource('courses',CoursesController::class);


Route::fallback(function(){
    return "ERROR";
});
