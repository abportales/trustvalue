<?php

use App\Http\Controllers\ApiAnnouncementController;
use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiBranchOfficeController;
use App\Http\Controllers\ApiBrandController;
use App\Http\Controllers\ApiCompanyController;
use App\Http\Controllers\ApiEmployeeTypeController;
use App\Http\Controllers\ApiEvaluationAnswerController;
use App\Http\Controllers\ApiEvaluationController;
use App\Http\Controllers\ApiEvaluationQuestionController;
use App\Http\Controllers\ApiEvidenceController;
use App\Http\Controllers\ApiLaboralAbsenceController;
use App\Http\Controllers\ApiLaboralAttendanceController;
use App\Http\Controllers\ApiLawHolidayController;
use App\Http\Controllers\ApiProductController;
use App\Http\Controllers\ApiQueryAttendanceController;
use App\Http\Controllers\ApiQuestionController;
use App\Http\Controllers\ApiRegionController;
use App\Http\Controllers\ApiSimulatorController;
use App\Http\Controllers\ApiSurveyAnswerController;
use App\Http\Controllers\ApiSurveyController;
use App\Http\Controllers\ApiUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// in a routes file

/** Auth */
Route::post('/login', [ApiAuthController::class, 'login']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    /** Auth */
    Route::get('logout', [ApiAuthController::class, 'logout']);

    //Cruds protegidos por permisos
    Route::group(['middleware' => ['permission']], function () {
        //full Apis
        Route::apiResource('companies', ApiCompanyController::class)->except('update');
        Route::apiResource('brands', ApiBrandController::class);
        Route::apiResource('regions', ApiRegionController::class);
        Route::apiResource('branch-offices', ApiBranchOfficeController::class);
        Route::apiResource('employee-types', ApiEmployeeTypeController::class);
        Route::apiResource('users', ApiUserController::class)->except('update');
        Route::apiResource('laboral-attendances', ApiLaboralAttendanceController::class);
        Route::apiResource('evidences', ApiEvidenceController::class)->except('update');
        Route::apiResource('announcements', ApiAnnouncementController::class)->except('update');
        Route::apiResource('products', ApiProductController::class)->except('update');
        Route::apiResource('surveys', ApiSurveyController::class);
        Route::apiResource('questions', ApiQuestionController::class);
        Route::apiResource('survey-answers', ApiSurveyAnswerController::class)->only('store');
        Route::apiResource('evaluations', ApiEvaluationController::class);
        Route::apiResource('evaluation-questions', ApiEvaluationQuestionController::class);
        Route::apiResource('evaluation-answers', ApiEvaluationAnswerController::class)->only('store');
        Route::apiResource('laboral-absences', ApiLaboralAbsenceController::class)->except('update');
        Route::apiResource('law-holidays', ApiLawHolidayController::class)->only('index','show');
        Route::apiResource('simulators', ApiSimulatorController::class);

        /** Requests with another key */
        Route::get('announcements-by-folio/{announcement:folio}', [ApiAnnouncementController::class, 'showByFolio'])->name('announcements-by-folio.show');
        Route::post('announcements-by-folio/{announcement:folio}', [ApiAnnouncementController::class, 'updateByFolio'])->name('announcements-by-folio.update');
        Route::delete('announcements-by-folio/{announcement:folio}', [ApiAnnouncementController::class, 'destroyByFolio'])->name('announcements-by-folio.destroy');

        /**
         * Updates with files (convert put to post)
         */
        Route::post('evidences/{evidence}', [ApiEvidenceController::class, 'update'])->name('evidences.update');
        Route::post('announcements/{announcement}', [ApiAnnouncementController::class, 'update'])->name('announcements.update');
        Route::post('companies/{company}', [ApiCompanyController::class, 'update'])->name('companies.update');
        Route::post('products/{product}', [ApiProductController::class, 'update'])->name('products.update');
        Route::post('laboral-absences/{laboral_absence}', [ApiLaboralAbsenceController::class, 'update'])->name('laboral-absences.update');
        Route::post('users/{user}', [ApiUserController::class, 'update'])->name('users.update');

        /** Excel import */
        Route::post('products-import', [ApiProductController::class, 'importProducts'])->name('products.import');

        /**
         * Queries
         */
        Route::get('employees-daily-reason', [ApiQueryAttendanceController::class, 'EmployeesDailyReason'])->name('employees-daily-reason.query');
    });
});
