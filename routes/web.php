<?php

use App\Http\Controllers\CheckController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\FilterCheckController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('search');
// });

// Route::get('/', [SearchController::class, 'index'])->name('form.index');
Route::get('/', [CheckController::class, 'index'])->name('form.index');



// Route::get('filter', [SearchController::class, 'search'])->name('form.search');
Route::get('filter', [CheckController::class, 'search'])->name('form.search');




//ajax routes for select option
// Route::get('get-universities/{country_id}', [FilterController::class, 'getUniversities']);
// Route::get('get-degree/{course_id}', [FilterController::class, 'getDegree']);
// Route::get('get-intakes', [FilterController::class, 'getIntakes']);
// Route::get('get-courses', [FilterController::class, 'getCourses']);


//ajax routes for checkbox option
Route::get('get-universities', [FilterCheckController::class, 'getUniversities']);
// Get degrees based on selected universities (array)
Route::get('get-degrees', [FilterCheckController::class, 'getDegrees']);
Route::get('get-intakes', [FilterCheckController::class, 'getIntakes']);
Route::get('get-courses', [FilterCheckController::class, 'getCourses']);




// Route::put('count', [SearchController::class, 'count'])->name('apply.count');
Route::put('count', [CheckController::class, 'count'])->name('apply.count');


Route::get('alert', function () {
    return view('opt_search');
});
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
