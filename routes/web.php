<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::post('/contact', [PublicController::class, 'submitLead'])->name('contact.submit');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PortfolioController;

Route::get('/dashboard', [AdminController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/leads', [LeadController::class, 'storePublic'])->name('leads.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('admin/services', ServiceController::class)->names('admin.services');
    Route::resource('admin/portfolios', PortfolioController::class)->names('admin.portfolios');
    
    Route::get('admin/leads', [LeadController::class, 'index'])->name('admin.leads.index');
    Route::patch('admin/leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('admin.leads.update-status');
    Route::delete('admin/leads/{lead}', [LeadController::class, 'destroy'])->name('admin.leads.destroy');
});

require __DIR__.'/auth.php';
