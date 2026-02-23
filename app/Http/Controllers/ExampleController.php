<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExampleController extends Controller
{
   public function showFibonacci()
    { 
         return view("example.form");
    }

 public function processFibonacci(Request $request)
{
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
}
}