<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\templatecontroller;

route::get('/', function () {
    return view('index');
});


Route::get('/', [TemplateController::class, 'index']);