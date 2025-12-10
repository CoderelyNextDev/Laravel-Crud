<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::resource('posts', PostController::class);
Route::resource('categories', CategoryController::class);

// Route::get('/home', function(){
//     return view('home');
// });
// Route::get('/contact', function(){
//     return view('contact');
// });
// Route::post("/formSubmitted", function(Request $request){
//    $request->validate([
//         'fullname' => 'required|min:8',
//         'email' => 'required|min:8|max:100|email'
//     ]);

//     $fullname = $request->input('fullname');
//     return $fullname;
 
// })->name('formSubmitted');

