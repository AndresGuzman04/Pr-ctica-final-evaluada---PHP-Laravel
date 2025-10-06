<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
// Que la raíz cargue el index del controlador
Route::get('/', [ProyectoController::class, 'index'])->name('proyecto.index');

// Resource genera todas las rutas RESTful
Route::resource('proyecto', ProyectoController::class);


Route::get('proyectos/pdf', [ProyectoController::class, 'pdf'])->name('proyecto.pdf');
Route::get('proyectos/{id}/pdf', [ProyectoController::class, 'pdfIndividual'])->name('proyecto.pdfIndividual');