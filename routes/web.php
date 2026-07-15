<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParcelleController;

// On redirige la page d'accueil (/) directement vers la liste des parcelles
// Route::get('/', [ParcelleController::class, 'index']
// );

Route::get('/test', function(){
    return view('parcelles.create') ;  
});
// Crée automatiquement les 7 routes (index, create, store, show, edit, update, destroy)
Route::resource('/parcelles', ParcelleController::class);
