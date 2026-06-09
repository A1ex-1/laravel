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
 Route::post('/todos', 
[ToDoController::class, 'store']
);
Route::get('/todos/create', 
[ToDoController::class, 'create']
);
 Route::post('/diaries', 
[DiariesController::class, 'store']
);
Route::get('/diaries/create', 
[DiariesController::class, 'create']
);
Route::get('/todos/{todo}',
 [ToDoController::class, 'show']
 );
 Route::get('/diaries/{diaries}',
 [DiariesController::class, 'show']
 );
 Route::get('/todos/{todo}/edit',
 [ToDoController::class, 'edit']
 );
 Route::put('/todos/{todo}',
 [ToDoController::class, 'update']
 );

