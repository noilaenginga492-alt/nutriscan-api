<?php

use App\Http\Controllers\MealHistoryController;
use App\Models\MealHistory;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $meals = MealHistory::orderByDesc('meal_id')->get();
    return view('welcome', compact('meals'));
});

Route::get('/meals', [MealHistoryController::class, 'index']);
Route::post('/meals', [MealHistoryController::class, 'store']);