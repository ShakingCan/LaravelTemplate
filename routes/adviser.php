<?php

use App\Http\Controllers\Adviser\AcademicTermController;
use App\Http\Controllers\Adviser\AdviserDashboardController;
use App\Http\Controllers\Adviser\FinancialReviewController;
use App\Http\Controllers\Adviser\GovernanceDocumentController;
use App\Http\Controllers\Adviser\IdDesignReviewController;
use App\Http\Controllers\Adviser\OfficerAssignmentController;
use App\Http\Controllers\Adviser\OfficerPositionController;
use App\Http\Controllers\Adviser\StudentRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Every signed-in user: read the current constitution / bylaws (FR-044)
    Route::get('/governance', [GovernanceDocumentController::class, 'index'])->name('governance.index');
    Route::get('/governance/versions/{version}/download', [GovernanceDocumentController::class, 'download'])->name('governance.download');

    // Advisers only
    Route::middleware('can:adviser')->prefix('adviser')->name('adviser.')->group(function () {
        Route::get('/', [AdviserDashboardController::class, 'index'])->name('dashboard');

        // Academic terms
        Route::get('/terms', [AcademicTermController::class, 'index'])->name('terms.index');
        Route::post('/terms', [AcademicTermController::class, 'store'])->name('terms.store');
        Route::put('/terms/{term}', [AcademicTermController::class, 'update'])->name('terms.update');
        Route::patch('/terms/{term}/activate', [AcademicTermController::class, 'activate'])->name('terms.activate');
        Route::delete('/terms/{term}', [AcademicTermController::class, 'destroy'])->name('terms.destroy');

        // Officer positions and assignments
        Route::get('/positions', [OfficerPositionController::class, 'index'])->name('positions.index');
        Route::post('/positions', [OfficerPositionController::class, 'store'])->name('positions.store');
        Route::put('/positions/{position}', [OfficerPositionController::class, 'update'])->name('positions.update');
        Route::delete('/positions/{position}', [OfficerPositionController::class, 'destroy'])->name('positions.destroy');

        Route::get('/assignments', [OfficerAssignmentController::class, 'index'])->name('assignments.index');
        Route::post('/assignments', [OfficerAssignmentController::class, 'store'])->name('assignments.store');
        Route::delete('/assignments/{assignment}', [OfficerAssignmentController::class, 'destroy'])->name('assignments.destroy');

        // Student records and CSV import
        Route::get('/students', [StudentRecordController::class, 'index'])->name('students.index');
        Route::get('/students/template', [StudentRecordController::class, 'template'])->name('students.template');
        Route::post('/students/import/preview', [StudentRecordController::class, 'importPreview'])->name('students.import.preview');
        Route::post('/students/import/commit', [StudentRecordController::class, 'importCommit'])->name('students.import.commit');
        Route::put('/students/{profile}', [StudentRecordController::class, 'update'])->name('students.update');

        // Finance review
        Route::get('/finance', [FinancialReviewController::class, 'index'])->name('finance.index');
        Route::patch('/finance/{entry}/approve', [FinancialReviewController::class, 'approve'])->name('finance.approve');
        Route::patch('/finance/{entry}/reject', [FinancialReviewController::class, 'reject'])->name('finance.reject');

        // Membership ID design approval
        Route::get('/id-designs', [IdDesignReviewController::class, 'index'])->name('id-designs.index');
        Route::patch('/id-designs/{design}/approve', [IdDesignReviewController::class, 'approve'])->name('id-designs.approve');
        Route::patch('/id-designs/{design}/reject', [IdDesignReviewController::class, 'reject'])->name('id-designs.reject');

        // Governance documents (management)
        Route::post('/governance', [GovernanceDocumentController::class, 'store'])->name('governance.store');
        Route::post('/governance/{document}/versions', [GovernanceDocumentController::class, 'storeVersion'])->name('governance.versions.store');
        Route::delete('/governance/{document}', [GovernanceDocumentController::class, 'destroy'])->name('governance.destroy');
    });
});
