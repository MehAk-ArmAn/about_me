<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AboutController;
/* Just lets the file know about your controller. Think of it like saying: “Hey, I’ll use this dude later.” */

Route::get('/', [AboutController::class, 'index']); 
/* 
   When someone visits '/' (the homepage), go to AboutController and run the index function. 
   That '::class' thing in PHP is just a shortcut to get the full name(path) of a class.
*/
