<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProduitController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bonjour', function () {
    return 'Bonjour Laravel !';
});

Route::get('/contact', function () {
    return 'Page de contact';
});

Route::get('/produits', [ProduitController::class, 'index']);

Route::get('/produits/{id}', function ($id) {
    return 'Produit numero: ' . $id;
})->whereNumber('id');

Route::get('/salut/{nom}', function ($nom) {
    return view('bonjour', ['nom' => $nom]);
});

Route::get('/accueil', function () {
    return view('accueil');
});

Route::get('/a-propos', function () {
    return view('apropos');
});