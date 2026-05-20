<?php

use Illuminate\Support\Facades\Route;
use Modules\Web\Http\Controllers\WebController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([], function () {
    Route::resource('web/frontend', WebController::class)->names('web-frontend');
});
Route::get('/', function () {
    return redirect()->route('jobs.index');
});
Route::get('/job-openings', \Modules\Web\Livewire\Jobs\ListJobs::class)->name('jobs.index');
Route::get('/job-openings/{id}', \Modules\Web\Livewire\Jobs\ShowJobs::class)->name('jobs.show');
Route::get('/job-openings/{id}/apply', \Modules\Web\Livewire\Jobs\ApplyJobs::class)->name('jobs.apply');

Route::get('/preview-upload/{filename}', [\Modules\Web\Http\Controllers\FilePreviewController::class, 'preview'])
    ->name('custom.preview')
    ->middleware('signed');
