<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return redirect()->route('inventory.index');
});

Route::get('/health', function () {
    return response()->json(['status' => 'ok'], 200);
});

Route::resource('inventory', InventoryController::class);
