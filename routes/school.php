<?php

use App\Http\Controllers\Backend\{
    SubjectController AS AdminSubjectController,
};
use App\Http\Controllers\School\{StudentController, ExamScheduleController, ExamMaxMarkController, ExamMarkController, SectionController, FeesController, FeesDiscountController, ClassController, TeacherController, HomeworkController, SubjectController, FeesCollectionController, NoticeBoardController, NoticeBoardTemplatesController, BusController, BusRouteController, HostelController, AttendanceController, ExamSyllabusController, SchoolController};
use App\Http\Controllers\School\LateFeeController;
use App\Http\Controllers\School\NotificationController;
use App\Http\Controllers\School\NotificationTemplatesController;
use App\Http\Controllers\School\Reports\{AdmitCardController, ClassByReportController, FeesReportController, StudentReportController, ClassReportController};
use Illuminate\Support\Facades\Route;

Route::prefix('school')->middleware(['auth', 'verified', 'school.session', 'role:school|teacher|management|principal|driver|staff|accounts'])->group(function () {


    Route::name('school.')->group(function () {
        Route::match(['get','post'], '/info',[SchoolController::class, 'info'])->name('info');
        Route::resource('direction', \App\Http\Controllers\School\DirectionController::class);
        Route::resource('gallery', \App\Http\Controllers\School\GalleryController::class);
        Route::post('/direction/status',[\App\Http\Controllers\School\DirectionController::class, 'updateStatus'])->name('direction.status');
    });

    Route::resource('/student', StudentController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);  // student
    Route::get('/upload', [StudentController::class, 'uploadStudent'])->name('student.upload');  // Bus
    Route::prefix('student')->name('student.')->group(function () {
        Route::post('/update/{id}', [StudentController::class, 'update'])->name('update');  // Bus
        Route::post('/ajax', [StudentController::class, 'index'])->name('ajax');  // Bus

        Route::post('/update-student-status', [StudentController::class, 'updateStatus'])->name('status');  // student
        Route::post('/import', [StudentController::class, 'import'])->name('import');  // student
        Route::post('/filters', [StudentController::class, 'filters'])->name('filters');  // student
    });

    Route::resource('/staff', \App\Http\Controllers\School\StaffController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
     Route::prefix('staff')->name('staff.')->group(function () {
        Route::post('/update/{id}', [\App\Http\Controllers\School\StaffController::class, 'update'])->name('update');  // Bus
        Route::post('/get-page-list', [\App\Http\Controllers\School\StaffController::class, 'getPageList'])->name('pagelist');  // Teacher
    });

    Route::resource('/teacher', TeacherController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);  // Teacher
    Route::prefix('teacher')->name('teacher.')->group(function () {
        Route::post('/update/{id}', [TeacherController::class, 'update'])->name('update');  // Bus

        Route::post('/update-teacher-status', [TeacherController::class, 'updateStatus'])->name('status');  // Teacher
    });
        Route::get('assign-student/{id}', [BusController::class, 'assigntToStudent'])->name('assign.student');
        Route::get('assign-student/destroy/{id}', [BusController::class, 'deleteAssigntStudent'])->name('assign-student.destroy');
        
        Route::post('/fetch-student', [BusController::class, 'fetchStudent'])->name('fetchStudent');
        Route::get('bus-assign-form/{id}', [BusController::class, 'assigntToBusFom']);
        Route::post('/bus-assign-to-student-save', [BusController::class, 'assignSave'])->name('assign.save');  // Bus
    Route::resource('/bus', BusController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);  // Teacher
    Route::prefix('bus')->name('bus.')->group(function () {
        Route::post('/update/{id}', [BusController::class, 'update'])->name('update');  // Bus


        Route::post('/update-bus-status', [BusController::class, 'updateStatus'])->name('status');  // Bus
        Route::post('/assign', [BusController::class, 'assign'])->name('assign');  // Bus
        Route::post('/classByStudent', [BusController::class, 'classByStudent'])->name('classByStudent');
    });

    Route::resource('/bus-route', BusRouteController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::prefix('bus-route')->name('bus-route.')->group(function () {
        Route::post('/update/{id}', [BusRouteController::class, 'update'])->name('update');  // Bus

        Route::post('/update-bus-route-status', [BusRouteController::class, 'updateStatus'])->name('status');  // Bus
    });

    Route::resource('/hostel', HostelController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);  // Teacher
    Route::prefix('hostel')->name('hostel.')->group(function () {
        Route::post('/update/{id}', [HostelController::class, 'update'])->name('update');
        Route::post('/update-hostel-status', [HostelController::class, 'updateStatus'])->name('status');  // Bus
    });

    Route::prefix('homework')->group(function () {
        Route::get('/', [HomeworkController::class, 'index'])->name('homework.index');
        Route::post('/', [HomeworkController::class, 'store'])->name('homework.create');
        Route::post('/getSubjects', [HomeworkController::class, 'getSubjects'])->name('homework.subjects');
    });
    Route::resource('subjects', SubjectController::class)->only(['create', 'index', 'store','update','edit']);
    Route::prefix('subjects')->name('subjects.')->group(function () {
        Route::post('/update/{id}', [SubjectController::class, 'update'])->name('update');
        Route::post('/ajax', [SubjectController::class, 'index'])->name('ajax');
        Route::post('/students', [SubjectController::class, 'students'])->name('students');
        Route::get('/class-optional', [SubjectController::class, 'classOptional'])->name('classOptional');
    });

    Route::resource('admit-card', AdmitCardController::class)->only(['index','store']);
    Route::prefix('admit-card')->name('admit-card.')->group(function () {
        Route::post('/update/{id}', [AdmitCardController::class, 'update'])->name('update');
        Route::get('/ajax', [AdmitCardController::class, 'classOptional'])->name('ajax');
        Route::post('/students', [AdmitCardController::class, 'students'])->name('students');
        Route::get('/class-optional', [AdmitCardController::class, 'classOptional'])->name('classOptional');
    });

    Route::get('/fees-report', [FeesReportController::class, 'index'])->name('fees-report.index');
    Route::get('/user-search', [FeesCollectionController::class, 'searchByStudent'])->name('searchByStudent');
    Route::get('/fees-collection/details/{id}', [FeesCollectionController::class, 'details']);

    Route::prefix('fees-collection')->name('fees-collection.')->group(function () {
        Route::get('/', [FeesCollectionController::class, 'index'])->name('index');
    Route::get('/generateReceipt/{id}', [FeesCollectionController::class, 'generateReceipt'])->name('generateReceipt');

        // Route::get('/generateReceipt', [FeesCollectionController::class, 'generateReceipt'])->name('generateReceipt');
        Route::get('/create', [FeesCollectionController::class, 'create'])->name('store');
        Route::get('/delete/{id}', [FeesCollectionController::class, 'delete']);
        Route::get('/send-delete-otp', [FeesCollectionController::class, 'sendDeleteOtp']);
        Route::post('/verify-delete-otp', [FeesCollectionController::class, 'verifyDeleteOtp']);
        Route::post('/', [FeesCollectionController::class, 'store'])->name('create');
        Route::post('/classByStudent', [FeesCollectionController::class, 'classByStudent'])->name('classByStudent');
        Route::post('/studentByAmount', [FeesCollectionController::class, 'studentByAmount'])->name('studentByAmount');
        Route::get('/studentByAmount', [FeesCollectionController::class, 'studentByAmount'])->name('studentByAmount');
    });

    Route::prefix('late-fees')->name('late-fees.')->controller(LateFeeController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('store');
        Route::post('/', 'store')->name('create');
        Route::post('/classByStudent', 'classByInstallments')->name('classByStudent');
        Route::post('/studentByAmount', 'studentByAmount')->name('studentByAmount');
    });

    Route::resource('/notice-boards', NoticeBoardController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::prefix('notice-boards')->name('notice-boards.')->group(function () {
        Route::post('/update/{id}', [NoticeBoardController::class, 'update'])->name('update');
        Route::post('/status', [NoticeBoardController::class, 'updateStatus'])->name('status');
        Route::post('/filters', [NoticeBoardController::class, 'filters'])->name('filters');
    });

    Route::resource('/notice-board-template', NoticeBoardTemplatesController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::prefix('notice-board-template')->name('notice-board-template.')->group(function () {
        Route::post('/update/{id}', [NoticeBoardTemplatesController::class, 'update'])->name('update');

        Route::post('/status', [NoticeBoardTemplatesController::class, 'updateStatus'])->name('status');
    });

    Route::resource('/notification-template', NotificationTemplatesController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::prefix('notification-template')->name('notification-template.')->group(function () {
        Route::post('/update/{id}', [NotificationTemplatesController::class, 'update'])->name('update');

        Route::post('/status', [NotificationTemplatesController::class, 'updateStatus'])->name('status');
    });

     Route::resource('/notification', NotificationController::class)->only(['create', 'index', 'store']);
    //  Route::resource('/notice-boards', NotificationController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::prefix('notification')->name('notification.')->group(function () {
        Route::post('/update/{id}', [NotificationController::class, 'update'])->name('update');
        Route::post('/status', [NotificationController::class, 'updateStatus'])->name('status');
        Route::post('/filters', [NotificationController::class, 'filters'])->name('filters');
    });



    Route::resource('/exam-syllabus', ExamSyllabusController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::prefix('exam-syllabus')->name('exam-syllabus.')->group(function () {
        Route::post('/update/{id}', [ExamSyllabusController::class, 'update'])->name('update');

        Route::post('/status', [ExamSyllabusController::class, 'updateStatus'])->name('status');
    });

    Route::resource('/exam-schedule', ExamScheduleController::class)->only(['create', 'index', 'store', 'destroy']);

    Route::prefix('exam-schedule')->name('exam-schedule.')->group(function () {
        Route::post('/status', [ExamScheduleController::class, 'updateStatus'])->name('status');
    });


    Route::resource('/exam-max-marks', ExamMaxMarkController::class)->only(['create', 'index', 'store', 'destroy','edit']);

    Route::prefix('exam-max-marks')->name('exam-max-marks.')->group(function () {
        Route::post('/ajax', [ExamMaxMarkController::class, 'index'])->name('ajax');
        Route::post('/status', [ExamMaxMarkController::class, 'updateStatus'])->name('status');
        Route::post('/update/{id}', [ExamMaxMarkController::class, 'update'])->name('update');
        Route::get('/get-exams-by-class', [ExamMaxMarkController::class, 'getExamsByClass'])->name('getExamsByClass');
        Route::get('/get-subjects-by-exam', [ExamMaxMarkController::class, 'getExamsBySubject'])->name('getExamsBySubject');
        Route::post('/export-excel', [ExamMaxMarkController::class, 'exportExcel'])->name('exportExcel');
        Route::post('/import-excel', [ExamMaxMarkController::class, 'importExcel'])->name('importExcel');
    });


      Route::resource('/exam-marks', ExamMarkController::class)->only(['create', 'index', 'store', 'destroy','edit']);

    Route::prefix('exam-marks')->name('exam-marks.')->group(function () {
        Route::post('/ajax', [ExamMarkController::class, 'ajax'])->name('ajax');
        Route::post('/status', [ExamMarkController::class, 'updateStatus'])->name('status');
        Route::post('/update/{id}', [ExamMarkController::class, 'update'])->name('update');
        Route::get('/get-exams-by-class', [ExamMarkController::class, 'getExamsByClass'])->name('getExamsByClass');
        Route::get('/get-subjects-by-exam', [ExamMarkController::class, 'getExamsBySubject'])->name('getExamsBySubject');
    });

    Route::prefix('fees-student')->group(function () {
        Route::name('fees.')->group(function () {
            Route::post('/type-class-ajax', [FeesController::class, 'typeClassAjax'])->name('typeClassAjax');  // fees
            Route::get('/form-type-class-ajax/{id?}/{type?}', [FeesController::class, 'formTypeClassAjax'])->name('formTypeClassAjax');  // fees
            Route::get('/form-type-class-lock/{id}', [FeesController::class, 'formTypeClassLock'])->name('formTypeClassLock');  // fees
            Route::get('/form-assign-fees-class-ajax/{id?}', [FeesController::class, 'formTypeAssignClassAjax'])->name('formTypeAssignClassAjax');  // fees

            Route::get('/form-assign-fees-class-lock/{id}', [FeesController::class, 'formTypeAssignClassLock'])->name('formTypeAssignClassLock');  // fees
        });

        Route::get('/', [FeesController::class, 'index'])->name('fees.index');  // fees
        Route::post('/session-by-class', [FeesController::class, 'sessionByClass'])->name('fees.sessionByClass');  // fees
        Route::post('/class-section-by', [FeesController::class, 'classSectionBy'])->name('fees.classSectionBy');  // fees
        Route::post('/class-by-student', [FeesController::class, 'classByStudent'])->name('fees.classByStudent');  // fees
        // Route::post('/class-by-student', [FeesController::class, 'classByStudent'])->name('fees.classByStudent');  // fees
        Route::post('/amount-by-student', [FeesController::class, 'studentByAmount'])->name('fees.studentByAmount');  // fees

        Route::post('/set-fees-type-to-class/{id?}', [FeesController::class, 'setFeesTypeToClass'])->name('fees.setFeesTypeToClass');  // fees
        Route::post('/set-fees-amount-to-class/{id?}', [FeesController::class, 'setFeesAmountToClass'])->name('fees.setFeesAmountToClass');  // fees
        Route::post('/set-fees-amount-to-student', [FeesController::class, 'setFeesAmountToStudent'])->name('fees.setFeesAmountToStudent');  // fees
        Route::post('/fees-amount-table', [FeesController::class, 'feesAmountTable'])->name('fees.feesAmountTable');  // fees
    });

    Route::prefix('fees-student-discount')->name('fees-discount.')->controller(FeesDiscountController::class)->group(function () {
        Route::post('/type-class-ajax', 'typeClassAjax')->name('typeClassAjax');  // fees
        Route::get('/form-type-class-ajax/{id?}', 'formTypeClassAjax')->name('formTypeClassAjax');  // fees
        Route::get('/form-type-class-lock/{id}', 'formTypeClassLock')->name('formTypeClassLock');  // fees
        Route::get('/form-assign-fees-class-ajax/{id?}', 'formTypeAssignClassAjax')->name('formTypeAssignClassAjax');  // fees

        Route::get('/form-assign-fees-class-lock/{id}', 'formTypeAssignClassLock')->name('formTypeAssignClassLock');  // fees

        Route::get('/', 'index')->name('index');  // fees
        Route::post('/session-by-class', 'sessionByClass')->name('sessionByClass');  // fees
        Route::post('/class-section-by', 'classSectionBy')->name('classSectionBy');  // fees
        Route::post('/class-by-student', 'classByStudent')->name('classByStudent');  // fees
        // Route::get('/class-by-student', 'getClassByStudent')->name('getclassByStudent');  // fees
        Route::post('/amount-by-student', 'studentByAmount')->name('studentByAmount');  // fees

        Route::post('/set-fees-type-to-class/{id?}', 'setFeesTypeToClass')->name('setFeesTypeToClass');  // fees
        Route::post('/set-fees-amount-to-class/{id?}', 'setFeesAmountToClass')->name('setFeesAmountToClass');  // fees
        Route::post('/set-fees-amount-to-student', 'setFeesAmountToStudent')->name('setFeesAmountToStudent');  // fees
        Route::post('/fees-amount-table', 'feesAmountTable')->name('feesAmountTable');  // fees

    });

    Route::name('school.')->group(function () {
        Route::prefix('class')->name('class.')->group(function () {
            Route::any('/', [ClassController::class, 'index'])->name('index');
            Route::post('/status', [ClassController::class, 'updateStatus'])->name('status');
            Route::delete('/destroy/{class}', [ClassController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('section')->name('section.')->group(function () {
            Route::any('/', [SectionController::class, 'index'])->name('index');
            Route::post('/status', [SectionController::class, 'updateStatus'])->name('status');
            Route::delete('/destroy/{section}', [SectionController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
            Route::get('/report', [AttendanceController::class, 'report'])->name('report');
            Route::post('/report-ajax', [AttendanceController::class, 'getAttendance'])->name('report.ajax');
            Route::post('/classByStudent', [AttendanceController::class, 'classByStudent'])->name('classByStudent');
            Route::post('/store', [AttendanceController::class, 'store'])->name('store');
        });

        Route::prefix('student-report')->name('student-report.')->group(function () {
            Route::get('/', [StudentReportController::class, 'index'])->name('index');
            Route::get('/report', [StudentReportController::class, 'report'])->name('report');
            Route::post('/report-ajax', [StudentReportController::class, 'getStudentsReport'])->name('report.ajax');
        });

        Route::prefix('class-report')->name('class-report.')->group(function () {
            Route::get('/', [ClassReportController::class, 'index'])->name('index');
            Route::get('/report', [ClassReportController::class, 'report'])->name('report');
            Route::post('/report-ajax', [ClassReportController::class, 'getClassReport'])->name('report.ajax');
        });
    });
});
