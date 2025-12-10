<?php

use App\Http\Controllers\QuotesController;

Route::get('/', [QuotesController::class, 'index']);
