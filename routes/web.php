<?php

use Illuminate\Support\Facades\Route;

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


Auth::routes();

Route::get('/', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('showlogin');

// Verify Activity Design/Report
Route::get('activity-design/{id}/verify', [App\Http\Controllers\ActivityDesignController::class, 'verify'])->name('activity-design.verify');
Route::get('activity-report/{id}/verify', [App\Http\Controllers\ActivityReportController::class, 'verify'])->name('activity-report.verify');

// View Activity Design
Route::get('activity-design/pdf/{id}', [App\Http\Controllers\ActivityDesignController::class, 'viewPdf'])->name('activity-design.pdf');
Route::get('activity-report/pdf/{id}', [App\Http\Controllers\ActivityReportController::class,'viewPdf'])->name('activity-report.pdf');

Route::group(['middleware' => 'auth'], function() {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // User Management
    Route::resource('user', App\Http\Controllers\UserController::class, ['except' => ['show']])->middleware('role:superadministrator|administrator');
    Route::post('user/deactivate', [App\Http\Controllers\UserController::class, 'deactivate'])->name('user.deactivate');
    Route::post('user/activate', [App\Http\Controllers\UserController::class, 'activate'])->name('user.activate');
    Route::post('user/restore/{id}', [App\Http\Controllers\UserController::class, 'restore'])->name('user.restore');
    
    // Role & Permission
    Route::resource('role',App\Http\Controllers\RoleController::class)->middleware('role:superadministrator');
    Route::resource('permission',App\Http\Controllers\PermissionController::class)->middleware('role:superadministrator');

    // Participant Management
    Route::post('participant/search', [App\Http\Controllers\ParticipantController::class, 'search'])->name('participant.search');
    Route::get('participant/search-result', [App\Http\Controllers\ParticipantController::class, 'searchResult'])->name('participant.result');
    Route::resource('participant', App\Http\Controllers\ParticipantController::class);

    // Project Management
    Route::resource('project',App\Http\Controllers\ProjectController::class)->middleware('role:superadministrator|meal-manager');

    //Activity Design Approval Process
    Route::post('activity-design/comment/{activitydesign}', [App\Http\Controllers\ActivityDesignController::class,'addComment'])->name('activity-design.comment');
    Route::post('activity-design/approval', [App\Http\Controllers\ActivityDesignController::class, 'approval'])->name('activity-design.approval');
    Route::get('activity-design/recall/{id}', [App\Http\Controllers\ActivityDesignController::class, 'recall'])->name('activity-design.recall');

    //Activity Design
    Route::post('activity-design/pax-form', [App\Http\Controllers\AjaxController::class, 'getExpectedPaxForm'])->name('expected-pax.form');
    Route::post('activity-design/sub-activity-form', [App\Http\Controllers\AjaxController::class, 'getSubActivityForm'])->name('sub-activity.form');
    Route::post('activity-design/melplan-form', [App\Http\Controllers\AjaxController::class, 'getMelplanForm'])->name('melplan.form');
    Route::post('activity-design/budget-item-form', [App\Http\Controllers\AjaxController::class, 'getBudgetItemForm'])->name('budget-item.form');
    Route::post('activity-design/annex-form', [App\Http\Controllers\AjaxController::class, 'getAnnexForm'])->name('annex.form');
    Route::get('activity-design/project-outputs', [App\Http\Controllers\AjaxController::class, 'getProjectOutput'])->name('get.project-outputs');
    Route::get('activity-design/project-activities', [App\Http\Controllers\AjaxController::class, 'getProjectActivity'])->name('get.project-activities');
    Route::get('activity-design/activity-sectors', [App\Http\Controllers\AjaxController::class, 'getActivitySector'])->name('get.activity-sectors');
    Route::get('activity-design/approved', [App\Http\Controllers\ActivityDesignController::class,'approved'])->name('activity-design.approved');
    Route::get('activity-design/for-review', [App\Http\Controllers\ActivityDesignController::class,'forReview'])->name('activity-design.for-review');
    Route::get('activity-design/reviewed', [App\Http\Controllers\ActivityDesignController::class,'reviewed'])->name('activity-design.reviewed');
    Route::get('activity-design/contributor', [App\Http\Controllers\ActivityDesignController::class,'contributor'])->name('activity-design.contributor');
    Route::put('activity-design/contribute/{id}', [App\Http\Controllers\ActivityDesignController::class,'contribute'])->name('activity-design.contribute');
    Route::get('activity-design/for-approval', [App\Http\Controllers\ActivityDesignController::class,'forApproval'])->name('activity-design.for-approval');
    Route::resource('activity-design', App\Http\Controllers\ActivityDesignController::class);

    //Activity Report Approval Process
    Route::post('activity-report/comment/{activityreport}', [App\Http\Controllers\ActivityReportController::class, 'addComment'])->name('activity-report.comment');
    Route::post('activity-report/approval', [App\Http\Controllers\ActivityReportController::class, 'approval'])->name('activity-report.approval');
    Route::get('activity-report/recall/{id}', [App\Http\Controllers\ActivityReportController::class, 'recall'])->name('activity-report.recall');

    //Activity Report
    Route::get('activity-report/create-report/{id}', [App\Http\Controllers\ActivityReportController::class, 'createReport'])->name('activity-report.create-report');
    Route::post('activity-report/pax-form', [App\Http\Controllers\AjaxController::class, 'getActualPaxForm'])->name('actual-pax.form');
    Route::post('activity-report/photo-form', [App\Http\Controllers\AjaxController::class, 'getPhotoForm'])->name('photo.form');
    Route::post('activity-report/challenges-form', [App\Http\Controllers\AjaxController::class, 'getChallengesForm'])->name('challenges.form');
    Route::get('activity-report/approved', [App\Http\Controllers\ActivityReportController::class,'approved'])->name('activity-report.approved');
    Route::get('activity-report/for-approval', [App\Http\Controllers\ActivityReportController::class,'forApproval'])->name('activity-report.for-approval');
    Route::get('activity-report/for-review', [App\Http\Controllers\ActivityReportController::class,'forReview'])->name('activity-report.for-review');
    Route::get('activity-report/contributor', [App\Http\Controllers\ActivityReportController::class,'contributor'])->name('activity-report.contributor');
    Route::put('activity-report/contribute/{id}', [App\Http\Controllers\ActivityReportController::class,'contribute'])->name('activity-report.contribute');
    Route::resource('activity-report', App\Http\Controllers\ActivityReportController::class);

    //Activity Registration
    Route::get('activity/registration/{id}', [App\Http\Controllers\ActivityRegistrationController::class, 'index'])->name('activity.registration.index');
    Route::post('activity/participant/delete', [App\Http\Controllers\ActivityRegistrationController::class, 'deleteParticipant'])->name('activity.participant.delete');
    Route::post('activity/participant/all-delete', [App\Http\Controllers\ActivityRegistrationController::class, 'deleteAllParticipant'])->name('activity.participant.all-delete');
    Route::post('activity/registration/search',[App\Http\Controllers\ActivityRegistrationController::class, 'addParticipantSearch'])->name('activity.registration.search');
    Route::post('activity/registration/participant/store',[App\Http\Controllers\ActivityRegistrationController::class, 'addParticipantStore'])->name('activity.registration.store');
    Route::post('activity/registration/location-participant/store',[App\Http\Controllers\ActivityRegistrationController::class, 'addLocationParticipantStore'])->name('activity.registration-location.store');
    Route::get('activity/attendance-template/download/{id}/{level}', [App\Http\Controllers\ActivityRegistrationController::class, 'attendanceTemplateDownload'])->name('attendance.template.download');

    //Activity Management
    Route::get('activity/qr/{id}/{link}', [App\Http\Controllers\ActivityController::class, 'getActivityQrCode'])->name('activity.qr');
    Route::resource('activity', App\Http\Controllers\ActivityController::class);

    //Settings
    Route::resource('activity-approver', App\Http\Controllers\ActivityApproverController::class);
    Route::resource('activity-category', App\Http\Controllers\ActivityCategoryController::class);
    Route::resource('budget-threshold', App\Http\Controllers\BudgetThresholdController::class);

});

Route::get('provinces/get', [App\Http\Controllers\AjaxController::class, 'getProvinces']);
Route::get('cities/get', [App\Http\Controllers\AjaxController::class, 'getCities']);
Route::get('barangays/get', [App\Http\Controllers\AjaxController::class, 'getBarangays']);

Route::get('participant/provinces/get', [App\Http\Controllers\AjaxController::class, 'getParticipantProvinces']);
Route::get('participant/cities/get', [App\Http\Controllers\AjaxController::class, 'getParticipantCities']);
Route::get('participant/barangays/get', [App\Http\Controllers\AjaxController::class, 'getParticipantBarangays']);