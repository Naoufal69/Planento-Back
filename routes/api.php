<?php

use Illuminate\Support\Facades\Route;

Route::prefix("/v1")->group(function(){
    Route::get('/version',function(){
        return response()->json([
            'version' => trim(file_get_contents(base_path('VERSION')))
        ]);
    });
});