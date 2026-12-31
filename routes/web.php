<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::livewire('/home', 'admin.home')
        ->name('home');

    Route::livewire('/admin/services', 'admin.services.index')
        ->name('services');

    Route::livewire('/admin/realisations', 'admin.realisations.index')
        ->name('realisations');

    Route::livewire('/admin/contacts', 'admin.contacts.index')
        ->name('contacts');

    Route::livewire('/admin/devis', 'admin.devis.index')
        ->name('devis');

    Route::livewire('/admin/temoignages', 'admin.temoignages.index')
        ->name('temoignages');

    Route::livewire('/admin/faqs', 'admin.faqs.index')
        ->name('faqs');

    Route::livewire('/admin/parametres', 'admin.parametres.index')
    ->name('parametres');
});

