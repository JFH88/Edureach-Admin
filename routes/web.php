<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\PlacementTestController;
use App\Http\Controllers\ImageSourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/interest', [InterestController::class, 'view'])->name('interest.view');
    Route::get('/interest/create', [InterestController::class, 'create_view'])->name('interest.create.view');
    Route::post('/interest/create', [InterestController::class, 'create_create'])->name('interest.create.create');
    Route::get('/interest/update/{interest_id}', [InterestController::class, 'update_view'])->name('interest.update.view');
    Route::post('/interest/update/{interest_id}', [InterestController::class, 'update_update'])->name('interest.update.update');


    Route::get('/subject', [SubjectController::class, 'view'])->name('subject.view');
    Route::get('/subject/create', [SubjectController::class, 'create_view'])->name('subject.create.view');
    Route::post('/subject/create', [SubjectController::class, 'create_create'])->name('subject.create.create');
    Route::get('/subject/update/{subject_id}', [SubjectController::class, 'update_view'])->name('subject.update.view');
    Route::post('/subject/update/{subject_id}', [SubjectController::class, 'update_update'])->name('subject.update.update');


    Route::get('/learning_material', [LearningMaterialController::class, 'view'])->name('learning_material.view');
    Route::get('/learning_material/create', [LearningMaterialController::class, 'create_view'])->name('learning_material.create.view');
    Route::post('/learning_material/create', [LearningMaterialController::class, 'create_create'])->name('learning_material.create.create');
    Route::get('/learning_material/update/{learning_material_id}', [LearningMaterialController::class, 'update_view'])->name('learning_material.update.view');
    Route::post('/learning_material/update/{learning_material_id}', [LearningMaterialController::class, 'update_update'])->name('learning_material.update.update');


    Route::get('/quiz', [QuizController::class, 'view'])->name('quiz.view');
    Route::get('/quiz/create', [QuizController::class, 'create_view'])->name('quiz.create.view');
    Route::post('/quiz/create', [QuizController::class, 'create_create'])->name('quiz.create.create');
    Route::get('/quiz/update/{quiz_id}', [QuizController::class, 'update_view'])->name('quiz.update.view');
    Route::post('/quiz/update/{quiz_id}', [QuizController::class, 'update_update'])->name('quiz.update.update');


    Route::get('/placement_test', [PlacementTestController::class, 'view'])->name('placement_test.view');
    Route::get('/placement_test/create', [PlacementTestController::class, 'create_view'])->name('placement_test.create.view');
    Route::post('/placement_test/create', [PlacementTestController::class, 'create_create'])->name('placement_test.create.create');
    Route::get('/placement_test/update/{placement_test_id}', [PlacementTestController::class, 'update_view'])->name('placement_test.update.view');
    Route::post('/placement_test/update/{placement_test_id}', [PlacementTestController::class, 'update_update'])->name('placement_test.update.update');


    Route::get('/image_source', [ImageSourceController::class, 'view'])->name('image_source.view');
    Route::get('/image_source/create', [ImageSourceController::class, 'create_view'])->name('image_source.create.view');
    Route::post('/image_source/create', [ImageSourceController::class, 'create_create'])->name('image_source.create.create');
    Route::get('/image_source/update/{image_source_id}', [ImageSourceController::class, 'update_view'])->name('image_source.update.view');
    Route::post('/image_source/update/{image_source_id}', [ImageSourceController::class, 'update_update'])->name('image_source.update.update');
});

require __DIR__.'/auth.php';
