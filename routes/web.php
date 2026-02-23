<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExampleController;

//Profile form
Route::redirect('/', '/profile/create');

Route::prefix('profile')->group(function () {
    Route::get('/create', [ProfileController::class, 'showForm']);
    Route::post('/result', [ProfileController::class, 'processForm']);
});

//Controller route
Route::prefix('example')->group(function () {
    Route::get('/create', [ExampleController::class, 'showFibonacci']);
    Route::post('/show_result', [ExampleController::class, 'processFibonacci']);
});

//Closure route
Route::post('/example/show_result', function(Request $request){
    $number = (int) $request->input('fibonacci');
    $data = [];

    if ($number <= 0) {
        return view('example.show', ['data' => []]);
    }

    $prev = 0;
    $current = 1;

    $data[] = $prev;

    if ($number > 1) {
        $data[] = $current;
    }

    if($number < 10){
    for ($i = 2; $i < $number; $i++) {
        $next = $prev + $current;
        $data[] = $next;

        $prev = $current;
        $current = $next;
    }
    } else if($number >= 10){
        for ($i = 2; $i < 10; $i++) {
        $next = $prev + $current;
        $data[] = $next;

        $prev = $current;
        $current = $next;
    }
    }

    return view('example.show', ['data' => $data]);
});

Route::get('/example/create', function(){
    return view("example.form");
});