<?php
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
 
    // Route::get('/', function () {
    //     return view('welcome');
    // });


// Route::get('/home',[HomeController::class,'index'])->middleware('auth');
//Route::resource('/crud',TaskController::class);
Route::get('siswaa', [SiswaaController::class, 'namaSiswa']);
Route::resource('siswa', SiswaController::class);
Route::resource('categories',CategoryController::class);
 //Route::get('/dongo',function(){
   //  return view ('gallery');
  
 ;