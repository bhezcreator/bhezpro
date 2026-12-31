<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'site.home')->name('welcome');
Route::livewire('/a-propos', 'site.about')->name('about');
Route::livewire('/services', 'site.services')->name('site.services');
Route::livewire('/realisations', 'site.portfolio')->name('site.portfolio');
Route::livewire('/contact', 'site.contact')->name('site.contact');
Route::livewire('/devis', 'site.quote')->name('quote');
Route::livewire('/temoignages', 'site.testimonials')->name('testimonials');
Route::livewire('/faq', 'site.faq')->name('faq');
Route::livewire('/expertise', 'site.expertise')->name('expertise');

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

