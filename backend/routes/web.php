<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ItemController::class, 'index'])->name('search.index');

/*Route::get('search.index', function () {
    return view('index');
});*/

Route::get('mylist/index', )->name('mylist.index');
