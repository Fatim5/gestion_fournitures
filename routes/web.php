<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DemandeFournitureController;

Route::get('/', [DemandeFournitureController::class, 'accueil'])->name('accueil');

Route::get('/ajouterFourniture', [DemandeFournitureController::class, 'ajouterFourniture'])->name('fourniture');
Route::post('/ajouterFourniture', [DemandeFournitureController::class, 'sauvegarder']);

Route::get('/afficherFourniture', [DemandeFournitureController::class, 'afficherFourniture'])->name('afficherFournitures');

Route::delete('/supprimerFourniture/{id}', [DemandeFournitureController::class, 'supprimerFourniture'])->name('supprimerFourniture');

Route::get('/modifierFourniture/{id}', [DemandeFournitureController::class, 'afficherModifierFourniture'])->name('modifierFourniture');
Route::post('/modifierFourniture/{id}', [DemandeFournitureController::class, 'modifierFourniture'])->name('modifierFourniture.update');
