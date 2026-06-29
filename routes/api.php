<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CardTemplateController;
use App\Http\Controllers\QuestionBlockController;
use App\Http\Controllers\BatchController;

Route::apiResource('courses', CourseController::class);
Route::apiResource('card-templates', CardTemplateController::class);
Route::apiResource('card-templates.blocks', QuestionBlockController::class);
Route::apiResource('batches', BatchController::class);
Route::post('batches/{batch}/process', [BatchController::class, 'process']);
Route::get('card-templates/{card_template}/validate-blocks', [App\Http\Controllers\CardTemplateController::class, 'validateBlocks']);

use App\Http\Controllers\AnswerKeyController;
Route::get('batches/{batch}/answer-keys', [AnswerKeyController::class, 'index']);
Route::post('batches/{batch}/answer-keys', [AnswerKeyController::class, 'store']);
Route::delete('answer-keys/{answerKey}', [AnswerKeyController::class, 'destroy']);
