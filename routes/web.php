<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return 'আমি প্রথমবার নিজের Route বানালাম!';
});
Route::get('/greeting', function () {
    return view('greeting',['name' => 'Shuvo']);
});