<?php

use App\Http\Controllers\DiariesController;
use App\Http\Controllers\ToDoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/why', function () {
    return view('why');
});
Route::get('/news', function () {
    return view('news');
});
Route::get('/lol', function () {
    return view('lol');
});
Route::get('/todos',
 [ToDoController::class, 'index']
 );
Route::get('/diaries',
 [DiariesController::class, 'index']
 );
Route::get('/todos/{todo}',
 [ToDoController::class, 'show']
 );
 Route::get('/diaries/{diaries}',
 [DiariesController::class, 'show']
 );
Route::post('/todos', 
[ToDoController::class, 'store']
);
