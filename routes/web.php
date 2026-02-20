<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ApprovalProjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CommandsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepPosController;
use App\Http\Controllers\EmployeesDatabase;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\KPIApprovalController;
use App\Http\Controllers\KPIController;
use App\Http\Controllers\LeaveApprovalController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ManageAccessController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\MedicalBalanceController;
use App\Http\Controllers\MedicalApprovalController;
use App\Http\Controllers\MedicalReimbursementController;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\ExportTimesheet;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReimburseController;
use App\Http\Controllers\ReimbursementApprovalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticatedSessionController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RecoveryCodeController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;
use Laravel\Fortify\Http\Controllers\TwoFactorQrCodeController;
use Laravel\Fortify\Http\Controllers\TwoFactorSecretKeyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/home');
})->middleware(['auth',  'suspicious', 'checkForErrors', 'verified', 'throttle:60,1']);

Route::get('/home', [HomeController::class, 'index'])->middleware(['checkForErrors', 'auth', 'verified'])->name('dashboard');

// Protect the Two-Factor Verification Route
Route::post('/two-factor-verify', [AuthenticatedSessionController::class, 'verifyTwoFactor'])
->name('two-factor.verify')
->middleware('throttle:5,1', 'suspiciousTexts', 'checkForErrors', 'suspicious'); // Allow only 5 attempts per minute

// Protect Two-Factor Challenge Routes
Route::middleware(['suspiciousTexts', 'checkForErrors', 'suspicious', 'guest'])->group(function () {
Route::get('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'create'])
    ->name('two-factor.login')
    ->middleware('throttle:10,1'); // Allow 10 requests per minute

Route::post('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:5,1'); // Allow only 5 attempts per minute
});

Route::middleware('checkForErrors', 'suspicious', 'auth')->group(function () {

    // Enable Two-Factor Authentication
    Route::post('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'store']);
    Route::delete('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'destroy']);
    // Get Recovery Codes
    Route::get('/user/two-factor-recovery-codes', [RecoveryCodeController::class, 'index']);
    Route::post('/user/two-factor-recovery-codes', [RecoveryCodeController::class, 'store']);
    // Generate QR Code for Authenticator App
    Route::get('/user/two-factor-qr-code', [TwoFactorQrCodeController::class, 'show']);
    // Generate Secret Key
    Route::get('/user/two-factor-secret-key', [TwoFactorSecretKeyController::class, 'show']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard-hr');
    Route::get('/api/card-values/{month}/{year}', [DashboardController::class, 'getData']);
    Route::get('/api/check-in-data/{month}/{year}', [DashboardController::class, 'getCheckInData']);
    Route::get('/api/project-allocation/{month}/{year}', [DashboardController::class, 'getProjectAllocationData']);
    Route::get('/api/disbursement/{year}', [DashboardController::class, 'getDisbursementData']);


    Route::get('/api/timesheet/events', [TimesheetController::class, 'fetchEventsTimesheet']);


    //On Dev Notification
    Route::get('/closed-menu', function () {
        // Set the session flash message
        Session::flash('warning', 'The menu you try to access is locked 🔒, thank you for your patience.');

        // Redirect back to the current page or any other specific page
        return redirect()->back();
    })->name('on.development');
    //KPI
    Route::get('/encrypt-params', function () {
        $quarter = request('quarter');
        $year = request('year');

        $encryptedQuarter = Crypt::encryptString($quarter);
        $encryptedYear = Crypt::encryptString($year);

        return redirect()->to('/key-performance-indicators/index/' . $encryptedQuarter . '/' . $encryptedYear);
    });
    Route::get('/encrypt-params-monitor', function () {
        // Retrieve the form inputs
        $user = request('user');
        $quarter = request('quarter');
        $year = request('year');

        // Encrypt the parameters
        $encryptedUser = Crypt::encryptString($user);
        $encryptedQuarter = Crypt::encryptString($quarter);
        $encryptedYear = Crypt::encryptString($year);

        // Redirect to the desired route with encrypted parameters
        return redirect()->to('/key-performance-indicators/monitor/' . $encryptedUser . '/' . $encryptedQuarter . '/' . $encryptedYear);
    });

    Route::get('/encrypt-params-timesheet', function (Request $request) {
        $year = $request->query('year');
        $month = $request->query('month');

        // Encrypt the year and month
        $encryptedYear = Crypt::encrypt($year);
        $encryptedMonth = Crypt::encrypt($month);

        // Generate the encrypted URL
        $encryptedUrl = url("/timesheet/entry/{$encryptedYear}/{$encryptedMonth}");

        // Return the encrypted URL as JSON
        return response()->json(['encryptedUrl' => $encryptedUrl]);
    });

    // Employee Routes
    Route::get('/download-cv-employee', [ManagementController::class, 'generateDocument']);
    Route::get('/generate-pdf', [ManagementController::class, 'generatePdf']);

    // User Routes
    Route::get('/checkEmailAccountAvailability/{userAccount}', [UserController::class, 'checkDuplicateEmail']);

    // Command Routes
    Route::get('/fetch-and-format-holidays', [HolidayController::class, 'fetchAndFormatHolidays']);
    Route::get('/generate-holidays', [HolidayController::class, 'fetchIndonesianHolidays']);
    Route::get('/cut-leave-based-on-joint-holidays', [CommandsController::class, 'cut_leave_based_on_joint_holidays']);
    Route::get('/send-timesheet-entry-reminder', [CommandsController::class, 'send_reminder_timesheet_entry']);
    Route::get('/send-timesheet-approval-reminder', [CommandsController::class, 'send_approval_timesheet_entry']);
    Route::get('/check-employment-status', [CommandsController::class, 'notify_hr_employment_status']);

    // Notification Center
    Route::get('/notification-center/{id}', [NotificationsController::class, 'index'])->name('notification.center');
    Route::post('/notification/read/true/{id}', [HomeController::class, 'changeStatus'])->name('status.read');

    Route::middleware(['restrictRequestbyRole'])->group(function () {

        Route::middleware(['checkUserAccess:101'])->group(function () {
            Route::get('/api/get-timesheet-events/{year}/{month}', [TimesheetController::class, 'getEvents'])->name('timesheet.events');
            Route::get('/api/get-holidays', [TimesheetController::class, 'getHolidays']);
            Route::post('/update-timesheet-date', [TimesheetController::class, 'updateDate']);
            Route::get('/fetch-sick-days', [TimesheetController::class, 'fetchSickDays'])->name('fetch.sickDays');

            // Timesheet - Editing
            Route::get('/get-data/{year}/{month}/{id}', [TimesheetController::class, 'getActivitiesEntry'])->name('timesheet.get-activities-entry');
            Route::post('/update-entries/{id}', [TimesheetController::class, 'updateActivitiesEntry'])->name('entries.update');

            // Timesheet - Main
            Route::get('/timesheet/{yearSelected?}', [TimesheetController::class, 'index'])->name('timesheet');
            Route::get('/timesheet/entry/{year}/{month}', [TimesheetController::class, 'timesheet_entry'])->name('timesheet.entry');
            Route::post('/entries', [TimesheetController::class, 'save_entries'])->name('entries.store');
            Route::post('/save_entries/holiday', [TimesheetController::class, 'save_entries_on_holiday'])->name('entries.store.holiday');
            Route::post('/multiple_entries', [TimesheetController::class, 'save_multiple_entries'])->name('multiple.entries.store');
            Route::get('/get-activities/{year}/{month}', [TimesheetController::class, 'getActivities'])->name('activities.get-activities');

            // Timesheet - Delete
            Route::get('/activities-delete/{id}', [TimesheetController::class, 'destroy'])->name('activities.destroy');
            Route::get('/activities-delete-all/{year}/{month}', [TimesheetController::class, 'destroy_all'])->name('activities.destroy-all');

            // Timesheet - Preview
            Route::get('/timesheet/entry/preview/{year}/{month}', [TimesheetController::class, 'preview'])->name('preview.timesheet');
            Route::get('/timesheet/entry/preview/print/{year}/{month}', [TimesheetController::class, 'print'])->name('print.timesheet');
            Route::get('/timesheet/entry/preview/surat_penugasan/download/{timesheet_id}/{id}', [TimesheetController::class, 'download_surat'])->name('timesheet.download-surat');

            // Timesheet - Submit
            Route::post('/timesheet/entry/submit/{year}/{month}', [TimesheetController::class, 'submit_timesheet'])->name('submit-timesheet');
            Route::get('/timesheet/entry/cancel_submit/{year}/{month}', [TimesheetController::class, 'cancel_submit_timesheet'])->name('cancel-submit-timesheet');
        });

        Route::middleware(['checkUserAccess:103'])->group(function () {
            // Timesheet - Summary and Reminders
            Route::get('/timesheet/summary/all', [TimesheetController::class, 'summary'])->name('summary');
            Route::get('/timesheet/summary/remind/{id}/{year}/{month}', [TimesheetController::class, 'remind'])->name('remind');
            Route::get('/timesheet/summary/preview/timesheet/{user_id}/{year}/{month}', [TimesheetController::class, 'ts_preview_summary'])->name('summary.preview.timesheet');
        });

        Route::middleware(['checkUserAccess:104'])->group(function () {
            // Timesheet - Review
            Route::get('/timesheet/review/fm', [ReviewController::class, 'review'])->name('review.finance');
            Route::get('/timesheet/review/manage-fares', [ReviewController::class, 'manage_fare'])->name('manage_fare');
            Route::get('/timesheet/review/fm/export/{month}/{year}', [ExportTimesheet::class, 'export_excel'])->name('export.fm.timesheet');
            Route::get('/timesheet/review/fm/export-allowance/{month}/{year}', [ExportTimesheet::class, 'export_excel_allowance'])->name('export.fm.allowance');
            Route::get('/timesheet/review/fm/review/{user_id}/{year}/{month}', [ReviewController::class, 'ts_preview'])->name('preview.fm.timesheet');
            Route::get('/timesheet/review/fm/preview/print/{year}/{month}/{user_timesheet}', [ReviewController::class, 'print_selected'])->name('print.selected.timesheet');
            Route::match(['get', 'post'], '/timesheet/review/reject-ts/{user_id}/{year}/{month}', [ReviewController::class, 'reject'])->name('review.timesheet.reject');
        });

        Route::middleware(['checkUserAccess:201'])->group(function () {
            // Approval Routes
            Route::get('/approval', [ApprovalController::class, 'index'])->name('approval.main');
        });

        Route::middleware(['checkUserAccess:203'])->group(function () {
            // Timesheet Approval
            Route::get('/approval/timesheet/preview/{user_id}/{year}/{month}', [ApprovalController::class, 'ts_preview'])->name('approval.preview.timesheet');
            Route::get('/approval/timesheet/preview/print/{year}/{month}/{user_timesheet}', [TimesheetController::class, 'print_selected'])->name('approval.print.selected.timesheet');
            Route::match(['get', 'post'], '/approval/timesheet/approve/{user_id}/{year}/{month}', [ApprovalController::class, 'approve'])->name('timesheet.approve');
            Route::match(['get', 'post'], '/approval/timesheet/reject/{user_id}/{year}/{month}', [ApprovalController::class, 'reject'])->name('timesheet.reject');
        });

        Route::middleware(['checkUserAccess:204'])->group(function () {
            // Project Approval
            Route::get('/approval/project/assignment/', [ApprovalProjectController::class, 'index'])->name('approval.project');
            Route::get('/approval/project/assignment/preview/{id}', [ApprovalProjectController::class, 'preview_assignment'])->name('preview.project.assignment');
            Route::get('/approval/project/assignment/approve/{id}', [ApprovalProjectController::class, 'approve_assignment'])->name('approve.project.assignment');
            Route::get('/approval/project/assignment/reject/{id}', [ApprovalProjectController::class, 'reject_assignment'])->name('reject.project.assignment');
        });

        Route::middleware(['checkUserAccess:205'])->group(function () {
            // Leave Approval
        });

        Route::post('/approval-leave/approve/{id}', [LeaveApprovalController::class, 'approve'])->name('leave.approve');
        Route::post('/approval-leave/reject/{id}', [LeaveApprovalController::class, 'reject'])->name('leave.reject');

        Route::middleware(['checkUserAccess:301'])->group(function () {
            // Leave Routes
            Route::get('/leave/history/{yearSelected?}', [LeaveController::class, 'history'])->name('leave.history');
            Route::post('/leave/request/entry', [LeaveController::class, 'leave_request_entry'])->name('leave.entry');
            Route::post('/weekend-replacement/entry', [LeaveController::class, 'weekend_replacement_entry'])->name('weekend.replacement.entry');
            Route::get('/leave/request/details/{id}', [LeaveController::class, 'leave_request_details'])
                ->name('leave.request.details')
                ->where('id', '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}');
            Route::get('/leave/history/cancel/{id}', [LeaveController::class, 'cancel_request'])->name('leave.cancel');
        });

        Route::middleware(['checkUserAccess:302'])->group(function () {
            Route::get('/leave/request/manage/all', [LeaveController::class, 'manage_request'])->name('leave.manage.requests');
            Route::get('/leave/request/manage/id/{id}/{month}/{year}', [LeaveController::class, 'emp_leave_request'])->name('leave.employee.requests');
        });

        Route::middleware(['checkUserAccess:303'])->group(function () {
            // Leave Management
            Route::get('/leave/manage/all', [LeaveController::class, 'manage'])->name('leave.manage');
            Route::get('/leave/manage/{id}', [LeaveController::class, 'manage_leave_emp'])->name('leave.manage.user');
            Route::get('/leave/manage/edit/{id}', [LeaveController::class, 'get_leave_emp'])->name('leave.edit.user');
            Route::post('/leave/manage/update/{id}', [LeaveController::class, 'update_leave_emp'])->name('leave.update.user');
            Route::post('/leave/manage/add_quota/{id}', [LeaveController::class, 'add_leave_quota'])->name('leave.add.quota');
            Route::post('/leave/manage/add_employee', [LeaveController::class, 'add_leave_employee'])->name('leave.add.employee');
            Route::get('/leave/manage/delete/{id}', [LeaveController::class, 'delete_leave_emp'])->name('leave.delete.user');
            Route::get('/retrieveLeaveRequestData/{id}', [LeaveController::class, 'get_item_data'])->name('leave.retrieve.request.data');
            Route::post('/leave-request/update/{id}', [LeaveController::class, 'update_item_data'])->name('leave.update.request.data');

            // Leave Request Admin Approval
            Route::get('/leave/request/manage/id/{id}/{month}/{year}/{idLeave}/approve', [LeaveController::class, 'approve_by_admin'])->name('leave.admin.approve');
            Route::get('/leave/request/manage/id/{id}/{month}/{year}/{idLeave}/reject', [LeaveController::class, 'reject_by_admin'])->name('leave.admin.reject');
            Route::get('/leave/request/manage/id/{idLeave}/delete', [LeaveController::class, 'delete_by_admin'])->name('leave.admin.delete');
            Route::put('/leave/request/manage/id/{idLeave}/update', [LeaveController::class, 'update_by_admin'])->name('leave.admin.update');
            Route::get('/leave/request/manage/id/{id}/{month}/{year}/{idLeave}', [LeaveController::class, 'get_leave_request_data'])->name('leave.request.data');
        });

        Route::middleware(['checkUserAccess:401'])->group(function () {// Project Assignment
            Route::get('/myprojects', [ProjectController::class, 'index'])->name('myproject');
        });

        Route::middleware(['checkUserAccess:402'])->group(function () {
            Route::get('/assignment/{yearSelected?}', [ProjectController::class, 'assigning'])->name('project.assigning');
            Route::post('/assignment/add_entries', [ProjectController::class, 'add_project_assignment'])->name('project.add_entries');
            Route::get('/assignment/member/{id}', [ProjectController::class, 'project_assignment_member'])->name('project.assignment.member');
            Route::post('/assignment/add_member_to_assignment/{assignment_id}', [ProjectController::class, 'add_project_member'])->name('project.add_member_to_assignment');
            Route::get('/project_list', [ProjectController::class, 'project_list'])->name('project.list');
            Route::get('/assignment/view/details/{id}', [ProjectController::class, 'project_assignment_member_view'])->name('project.assignment.view.details');
            Route::get('/assignment/member/delete/{id}', [ProjectController::class, 'project_assignment_member_delete'])->name('project.assignment.member.delete');
            Route::get('/project_list/delete/assignment/member/{id}/{project_assignment_id}', [ProjectController::class, 'project_assignment_member_delete_two'])->name('project.assignment.member.delete.two');

            // Delete Assignment
            Route::delete('/assignment/delete/{id}', [ProjectController::class, 'project_assignment_delete'])->name('project.assignment.delete');
        });

        Route::middleware(['checkUserAccess:403'])->group(function () {
            // Client Management
            Route::post('/client/create', [ProjectController::class, 'create_new_client'])->name('client.create');
            Route::get('/retrieveClients', [ProjectController::class, 'getClientsRows'])->name('client.list');
            Route::delete('/project_list/delete/client/{id}', [ProjectController::class, 'delete_client'])->name('client.delete');

            // Project Management
            Route::post('/project_list/new', [ProjectController::class, 'create_new_project'])->name('project.create');
            Route::get('/retrieveLocations', [ProjectController::class, 'listLocations'])->name('location.list');
            Route::post('/location/create', [ProjectController::class, 'create_new_location'])->name('location.create');
            Route::delete('/project_list/delete/location/{id}', [ProjectController::class, 'delete_location'])->name('location.delete');
            Route::get('/project_list/view/details/{id}', [ProjectController::class, 'company_project_view'])->name('project.view.details');
            Route::delete('/project_list/delete/{id}', [ProjectController::class, 'project_delete'])->name('project.delete');

            // Project Roles
            Route::get('/retrieveProjectRoles', [ProjectController::class, 'listProjectRoles'])->name('project.roles.list');
            Route::get('/retrieveProjectLocation/item/{id}', [ProjectController::class, 'getLocation'])->name('project.location');
            Route::get('/retrieveClient/item/{id}', [ProjectController::class, 'getClient'])->name('project.client');
            Route::post('/update-client-data/{id}', [ProjectController::class, 'updateClientData'])->name('client.update');
            Route::post('/update-fare-allowance/{id}', [ProjectController::class, 'updateAllowanceData'])->name('fare.update.allowance');
            Route::post('/update-fare-role/{id}', [ProjectController::class, 'updateRoleData'])->name('fare.update.role');

            // Project Role Management
            Route::get('/retrieveProjectRoles/item/{id}', [ProjectController::class, 'getRole'])->name('project.role.get');
            Route::post('/projectRole/create', [ProjectController::class, 'create_new_project_roles'])->name('project.role.create');
            Route::delete('/project_list/delete/project_role/{id}', [ProjectController::class, 'delete_project_role'])->name('project.role.delete');

            // Project Data
            Route::get('/retrieveProjectData/{id}', [ProjectController::class, 'retrieveProjectData'])->name('project.data.retrieve');
            Route::put('/project_list/edit/save/{project}', [ProjectController::class, 'updateProjectData'])->name('project.update');
            Route::get('/retrieveUsrPeriodData/{id}', [ProjectController::class, 'retrieveUsrPeriodData'])->name('user.period.data');
            Route::put('/project_list/edit/usr/save/{usr_id}', [ProjectController::class, 'updateUserPeriod'])->name('user.period.update');


            // Export Project
            Route::get('/export-project-organization', [ProjectController::class, 'export'])->name('export.project.organization');
        });

        Route::middleware(['checkUserAccess:404'])->group(function () {
            // Requested Assignments
            Route::get('/assignment/requested/by/user', [ProjectController::class, 'requested_assignment'])->name('assignment.requested');
            Route::post('/assignment/request', [ProjectController::class, 'requested_assignment_entry'])->name('assignment.request');
            Route::get('/assignment/requested/by/user/view/{id}', [ProjectController::class, 'requested_assignment_view'])->name('assignment.requested.view');
            Route::get('/assignment/requested/by/user/approve/{id}', [ProjectController::class, 'requested_assignment_approve'])->name('assignment.requested.approve');
            Route::get('/assignment/requested/by/user/reject/{id}', [ProjectController::class, 'requested_assignment_reject'])->name('assignment.requested.reject');
            Route::post('/assignment/add_entries/based_on/request/{id}', [ProjectController::class, 'add_project_assignment_from_request'])->name('assignment.add.from.request');
        });

        Route::middleware(['checkUserAccess:501'])->group(function () {
            // Reimbursement Routes
            Route::get('/reimbursement/history/{yearSelected?}', [ReimburseController::class, 'history'])->name('reimburse.history');
            Route::get('/reimbursement/create/request', [ReimburseController::class, 'create_request'])->name('reimburse.new.req');
            Route::post('/reimbursement/create/submit', [ReimburseController::class, 'submit_request'])->name('reimburse-submission');
            Route::get('/reimbursement/view/{id}', [ReimburseController::class, 'view_details'])->name('reimburse.view.req');
            Route::get('/retrieveReimburseData/{id}', [ReimburseController::class, 'retrieveReimburseData'])->name('reimburse.retrieve.data');
            Route::get('/retrieveReimburseDataApproval/{id}', [ReimburseController::class, 'retrieveReimburseDataApproval'])->name('reimburse.retrieve.approval');
            Route::post('/reimbursement/edit/save/{usr_id}', [ReimburseController::class, 'updateReimburseData'])->name('reimburse.edit.save');

        });

        Route::middleware(['checkUserAccess:502'])->group(function () {
            Route::get('/reimbursement/finance/confirm-receivable/{id}', [ReimburseController::class, 'confirmReceivableReceipt'])->name('reimburse.finance.confirm');
            Route::post('/reimbursement/finance/approve/{item_id}', [ReimburseController::class, 'approveReimburseDataFinance'])->name('reimburse.finance.approve');
            Route::post('/reimbursement/finance/reject/{item_id}', [ReimburseController::class, 'rejectReimburseDataFinance'])->name('reimburse.finance.reject');
            Route::delete('/reimbursement/history/cancel/{id}', [ReimburseController::class, 'cancel_request'])->name('reimburse.cancel');
            Route::get('/reimbursement/view/preview/{id}', [ReimburseController::class, 'previewPdf'])->name('reimburse.pdf.preview');
            Route::get('/download-receipt/reimbursement/{id}', [ReimburseController::class, 'downloadReceipt'])->name('reimburse.download.receipt');

            Route::match(['get', 'post'], '/approval/reimburse/view/approve/{id}', [ReimbursementApprovalController::class, 'approve'])->name('reimburse.approve');
            Route::match(['get', 'post'], '/approval/reimburse/view/reject/{id}', [ReimbursementApprovalController::class, 'reject'])->name('reimburse.reject');
            Route::get('/approval/reimburse/view/{id}', [ReimbursementApprovalController::class, 'view_details'])->name('reimburse.approval.view');

            Route::get('/reimbursement/manage', [ReimburseController::class, 'manage'])->name('reimburse.manage');
            Route::post('/reimbursement/manage/disbursed/all', [ReimburseController::class, 'disbursed_all'])->name('reimburse.disbursed.all');
            Route::get('/reimbursement/manage/disbursed-item/{formId}', [ReimburseController::class, 'disbursed_item'])->name('reimburse.disbursed.item');
            Route::post('/reimbursement/manage/disbursed-item-with-slip/{formId}', [ReimburseController::class, 'disbursed_item_with_slip'])->name('reimburse.disbursed.item.with.slip');
            Route::get('/reimbursement/slip/{id}', [ReimburseController::class, 'downloadSlip'])->name('reimburse.download.slip');
            Route::get('/reimbursement/manage/view/{id}', [ReimburseController::class, 'manage_view_details'])->name('reimburse.manage.view');
            Route::get('/reimbursement/create_order_letter/{id}', [ReimburseController::class, 'create_order_letter'])->name('reimburse.create.order.letter');
            Route::post('/reimbursement/manage/reject-request/{formId}', [ReimburseController::class, 'reject_request'])->name('reimburse.reject.request');
            Route::post('/reimbursement/create_multiple_order_letter', [ReimburseController::class, 'create_multiple_order_letter'])->name('reimburse.create.multiple.order.letter');
        });

        Route::middleware(['checkUserAccess:503'])->group(function () {
            Route::get('/reimbursement/payment', [ReimburseController::class, 'payment'])->name('reimburse.payment');
            Route::get('/reimbursement/payment/view/item/{id}', [ReimburseController::class, 'disbursed_view_details'])->name('reimburse.payment.view');
            Route::post('/reimbursement/export/selected-items', [ReimburseController::class, 'export_selected'])->name('reimburse.export.selected');
            Route::get('/reimbursement/export/request/{id}', [ReimburseController::class, 'export'])->name('reimburse.export');
        });

        Route::middleware(['checkUserAccess:901'])->group(function () {
            // Employees Database
            Route::get('/manage/list/employees', [EmployeesDatabase::class, 'index'])->name('emp.database');
            Route::get('/manage/list/employees/cv-creator/{id}', [EmployeesDatabase::class, 'cv_preview'])->name('emp.cv.preview');
            Route::get('/manage/list/export-users', [EmployeesDatabase::class, 'exportData'])->name('export.users');
        });

        Route::middleware(['checkUserAccess:902'])->group(function () {
            // Exit Clearance
            Route::get('/hr/exit_clearance', [HrController::class, 'exit_clear'])->name('exit.clearance');
            Route::get('/hr/exit_clearance/print/{id}', [HrController::class, 'print'])->name('exit.clearance.print');
            Route::put('/hr/exit_clearance/resign_emp', [HrController::class, 'resign_emp'])->name('exit.clearance.resign');
        });

        Route::middleware(['checkUserAccess:903'])->group(function () {
            //manage access
            Route::get('/manage-access', [ManageAccessController::class, 'index'])->name('manage.access');
            Route::post('/assign-role-to-page', [ManageAccessController::class, 'grant_access_to_roles'])->name('assign.roles.to.page');
            Route::get('/reset-access/{id}', [ManageAccessController::class, 'remove_access'])->name('remove.access');
        });

        Route::middleware(['checkUserAccess:905'])->group(function () {
            // Company Regulation
            Route::get('/hrtools/manage/edit/{id}', [ManagementController::class, 'delete'])->name('regulation.delete');
            Route::get('/hr/compliance', [HrController::class, 'index'])->name('hr.compliance');
            Route::post('/post-data/to/fingerprint/machine', [HrController::class, 'add_user_fingerprint'])->name('fingerprint.add');
            Route::get('/hr/compliance/integration/delete/{id}', [HrController::class, 'delete_user_fingerprint'])->name('fingerprint.delete');

            // Timesheet and Regulations
            Route::get('/hr/compliance/timesheet/settings', [HrController::class, 'timesheet'])->name('timesheet.settings');
            Route::put('/hr/compliance/timesheet/settings/save', [HrController::class, 'timesheet_settings_save'])->name('timesheet.settings.save');
            Route::put("/hr/compliance/update/regulations", [HrController::class, 'update_regulation'])->name('regulation.update');
            Route::put("/hr/compliance/update/cutoff-date", [HrController::class, 'update_cutoffdate'])->name('cutoff_date.update');

            // System Management
            Route::post('/system-management/add-new-approver', [HrController::class, 'add_new_approver'])->name('approver.add');
            Route::get('/system-management/remove-approver/{id}', [HrController::class, 'remove_approver'])->name('remove.approver');
        });

        Route::middleware(['checkUserAccess:906'])->group(function () {
            //Marketing
            Route::get('/news-feed', [CampaignController::class, 'campaign'])->name('marketing-campaign');
            Route::get('/news-feed/preview/{id}', [CampaignController::class, 'preview_campaign'])->name('preview-campaign');
            Route::post('/store-campaign', [CampaignController::class, 'store'])->name('campaign.store');
            Route::get('/fetch-campaign-data/{itemId}', [CampaignController::class, 'show'])->name('campaign.show');
            Route::put('/update-campaign/{itemId}', [CampaignController::class, 'update'])->name('campaign.update');
            Route::delete('/news-feed/delete-item/{id}', [CampaignController::class, 'delete_campaign'])->name('delete-campaign');
        });

        Route::middleware(['checkUserAccess:907'])->group(function () {
            // Holiday Management
            Route::get('/management/holiday-date/entry', [ManagementController::class, 'holiday_date_entry'])->name('holiday.date');
            Route::post('/management/holiday-date/save', [ManagementController::class, 'holiday_date_save'])->name('holiday.save');
            Route::get('/management/holiday-date/delete/{id}', [ManagementController::class, 'delete_holiday'])->name('holiday.delete');
        });

        Route::middleware(['checkUserAccess:908'])->group(function () {
            // Manage Users
            Route::get('/manage/users', [UserController::class, 'index'])->name('manage.users');
            Route::get('/manage/users/new-user-registration', [UserController::class, 'user_creation'])->name('users.create');
            Route::get('/manage/users/non-internal/new-user-registration', [UserController::class, 'freelance_creation'])->name('users.freelance.create');
            Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
            Route::post('/users/non-internal/store', [UserController::class, 'store_freelance'])->name('users.freelance.store');
            Route::get('/users/preview/{id}', [UserController::class, 'preview'])->name('users.preview');
            Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
            Route::get('/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete');
            Route::post('/users/reset-password/{id}', [UserController::class, 'reset_user_password'])->name('reset.user.password');
            Route::get('/check-user-id/{userId}', [UserController::class, 'checkUserId']);

        });

        Route::middleware(['checkUserAccess:701'])->group(function () {
            //KPI
            Route::get('/key-performance-indicators/index/{quarterSelected?}/{yearSelected?}', [KPIController::class, 'index'])->name('kpi');
            Route::post('/kpi-store', [KPIController::class, 'store'])->name('kpis.store');
            Route::get('/kpi/{id}/edit', [KPIController::class, 'edit'])->name('kpis.edit');
            Route::put('/kpi-update/{id}', [KPIController::class, 'update'])->name('kpis.update');
            Route::post('/pencapaian-kpi/store/{kpi}', [KPIController::class, 'store_pencapaian'])->name('pencapaian.kpi.store');
            Route::get('/pencapaian-kpi/edit/{id}', [KPIController::class, 'edit_pencapaian'])->name('pencapaian.kpi.edit');
            Route::delete('/pencapaian-kpi/delete/{id}', [KPIController::class, 'delete_pencapaian'])->name('pencapaian.kpi.delete');
            Route::post('/pencapaian-kpi/update/{id}', [KPIController::class, 'update_pencapaian'])->name('pencapaian.update');
            Route::get('/key-performance-indicators/achievements/{id}/{quarter}/{year}', [KPIController::class, 'pencapaian'])->name('pencapaian-kpi');
            Route::delete('/delete-kpi/{id}', [KPIController::class, 'destroy'])->name('kpi.destroy');
            Route::delete('/delete-pencapaian-kpi/{id}', [KPIController::class, 'destroy_pencapaian'])->name('pencapaian.kpi.destroy');
            Route::get('/key-performance-indicators/manage-items/{yearSelected?}', [KPIController::class, 'manage'])->name('manage-kpi');
            Route::get('/key-performance-indicators/report', [KPIController::class, 'report'])->name('report-kpi');
            Route::post('/duplicate-kpis/{year}', [KPIController::class, 'duplicateKpis'])->name('kpis.duplicate');
            Route::post('/key-performance-indicators/downloadPdf', [KPIController::class, 'downloadPdf'])->name('kpi.downloadPdf');
            Route::get('/download-evidence/{id}', [KPIController::class, 'downloadEvidence'])->name('download.evidence');

            //MOnitor
            Route::get('/key-performance-indicators/monitor/{userId?}/{quarterSelected?}/{yearSelected?}', [KPIController::class, 'monitor'])->name('monitor-kpi');
            Route::get('/key-performance-indicators/monitor-achievements/{id}/{quarter}/{year}', [KPIController::class, 'monitor_pencapaian'])->name('monitor-pencapaian-kpi');

            Route::get('/approval-kpi', [KPIApprovalController::class, 'index'])->name('approval.kpi');
            Route::get('/approval-kpi/key-performance-indicators/achievements/{id}/{quarter}/{year}/{userId}/{kpiPencapaianId}', [KPIApprovalController::class, 'preview_pencapaian'])->name('preview-kpi-approval');
            Route::match(['get', 'post'], '/approval-kpi/approve/{id}', [KPIApprovalController::class, 'approve'])->name('kpi.approve');
            Route::match(['get', 'post'], '/approval-kpi/reject/{id}', [KPIApprovalController::class, 'reject'])->name('kpi.reject');
        });

        Route::middleware(['checkUserAccess:909'])->group(function () {
            // Department and Position Management
            Route::get('/hrtools/manage/position', [DepPosController::class, 'index'])->name('position.manage');
            Route::post('/manage/add_department', [DepPosController::class, 'add_department'])->name('department.add');
            Route::get('/manage/delete_department/{id}', [DepPosController::class, 'delete_department'])->name('department.delete');
            Route::post('/manage/add_position', [DepPosController::class, 'add_position'])->name('position.add');
            Route::get('/manage/delete_position/{id}', [DepPosController::class, 'delete_position'])->name('position.delete');
            // Management
            Route::get('/management/security_&_roles', [ManagementController::class, 'roles'])->name('management.roles');
            Route::get('/management/security_&_roles/manage/access', [ManagementController::class, 'manage_access'])->name('management.access');
            Route::post('/manage/roles/assign_roles', [ManagementController::class, 'assign_roles'])->name('roles.assign');
            Route::match(['get', 'post'], '/management/security_&_roles/add/access', [ManagementController::class, 'grant_access_to_roles'])->name('access.grant');
            Route::post('/manage/roles/add_roles', [ManagementController::class, 'add_roles'])->name('roles.add');
            Route::get('/manage/roles/delete/{id}', [ManagementController::class, 'delete_roles'])->name('roles.delete');

            // Link Non-Page Actions
            Route::get('/management/security_&_roles/remove/roles/{id}', [ManagementController::class, 'remove_roles_from_user'])->name('roles.remove');
            Route::get('/management/security_&_roles/remove/access/{id}', [ManagementController::class, 'remove_access'])->name('access.remove');
        });

        Route::middleware(['checkUserAccess:910'])->group(function () {
            // Management Roles
            Route::get('/management/security_&_roles/manage/roles', [ManagementController::class, 'manage_roles'])->name('management.manage_roles');

            // Link Non-Page Actions
            Route::get('/management/security_&_roles/remove/roles/{id}', [ManagementController::class, 'remove_roles_from_user'])->name('roles.remove');
            Route::get('/management/security_&_roles/remove/access/{id}', [ManagementController::class, 'remove_access'])->name('access.remove');

            ///Manage Roles
            Route::get('/manage-roles', [RolesController::class, 'index'])->name('manage.roles');
            Route::post('/post-new-roles', [RolesController::class, 'store'])->name('roles.store');
            Route::delete('/delete-roles/{id}', [RolesController::class, 'destroy'])->name('roles.destroy');
        });

        // Timesheet - Update and Preferences
        Route::post('/update-auto-submit', [TimesheetController::class, 'updateAutoSubmit'])->name('timesheet.update-auto-submit');
        Route::get('/get-user-pref', [TimesheetController::class, 'getUserPref'])->name('timesheet.get-user-pref');

        // Timesheet - Download Surat Penugasan
        Route::get('/timesheet/user/preview/surat_penugasan/download/{timesheet_id}', [TimesheetController::class, 'download_surat'])->name('user.download-surat');

        // Management Controller Routes
        Route::get('/retrieveRolesHO', [ManagementController::class, 'retrieveRoles'])->name('management.retrieve-roles');

        Route::get('/approval-history', [ApprovalController::class, 'history'])->name('approval.history');
        Route::get('/approval/timesheet/p', [ApprovalController::class, 'timesheet_approval'])->name('approval_primary');
        Route::get('/approval/leave/{yearSelected?}', [LeaveApprovalController::class, 'leave_approval'])->name('approval.leave');
        Route::get('/approval/reimburse/{yearSelected?}', [ReimbursementApprovalController::class, 'reimbursement_approval'])->name('approval.reimburse');
        Route::get('/approval/medical', [ApprovalController::class, 'medical_approval'])->name('approval.medical');

        // Holiday Approval
        Route::get('/approval/holidays-approval', [ApprovalController::class, 'holidayApproval'])->name('approval.holidays');
        Route::get('/retrieveHolidaysDetail/{id}', [ApprovalController::class, 'retrieveHolidaysData'])->name('retrieve.holidays.detail');
        Route::match(['get', 'post'], '/approval/holidays/approve/{id}', [ApprovalController::class, 'approve_holidays'])->name('holidays.approve');
        Route::match(['get', 'post'], '/approval/holidays/reject/{id}', [ApprovalController::class, 'reject_holidays'])->name('holidays.reject');

        // Profile Routes
        Route::get('/myprofile', [MyProfileController::class, 'index'])->name('myprofile');
        Route::post('/profile/reset-password', [MyProfileController::class, 'reset_password'])->name('profile.reset.password');

        // Check User ID
        Route::post('/check-user-id', function () {
            $userId = request('usr_id');
            $user = App\Models\User::where('id', $userId)->first();

            return response()->json(['exists' => $user ? true : false]);
        })->name('users.check_id');

        Route::middleware(['checkUserAccess:604'])->group(function () {
            // Medical Reimbursement
            Route::get('/medical-reimbursement/history/{yearSelected?}', [MedicalReimbursementController::class, 'history'])->name('medical.history');
            Route::get('/medical-reimbursement/create/request', [MedicalReimbursementController::class, 'create_request'])->name('medical.create.request');
            Route::post('/medical-reimbursement/create/submit', [MedicalReimbursementController::class, 'submit_request'])->name('medical-submission');

            Route::get('/medical-reimbursement/view/{id}', [MedicalReimbursementController::class, 'view_details'])->name('medical.view');
            Route::get('/retrieveMedicalData/{id}', [MedicalReimbursementController::class, 'retrieveReimburseData'])->name('medical.retrieve.data');
            Route::get('/retrieveMedicalBalanceData/{id}', [MedicalReimbursementController::class, 'retrieveMedicalBalanceData'])->name('medical.retrieve.balance');
            Route::get('/retrieveMedicalDataApproval/{id}', [MedicalReimbursementController::class, 'retrieveReimburseDataApproval'])->name('medical.retrieve.approval');
            Route::post('/medical-reimbursement/edit/save/{usr_id}', [MedicalReimbursementController::class, 'updateReimburseData'])->name('medical.edit.save');
            Route::post('/medical-reimbursement/manage-balance/update/{usr_id}', [MedicalReimbursementController::class, 'updateBalanceData'])->name('medical.balance.update');

            Route::get('/medical-reimbursement/finance/confirm-receivable/{id}', [MedicalReimbursementController::class, 'confirmReceivableReceipt'])->name('medical.finance.confirm');
            Route::post('/medical-reimbursement/finance/approve/{item_id}', [MedicalApprovalController::class, 'approveReimburseDataFinance'])->name('medical.finance.approve');
            Route::post('/medical-reimbursement/finance/reject/{item_id}', [MedicalApprovalController::class, 'rejectReimburseDataFinance'])->name('medical.finance.reject');

            Route::delete('/medical-reimbursement/history/cancel/{id}', [MedicalReimbursementController::class, 'cancel_request'])->name('medical.cancel');
            Route::get('/medical-reimbursement/view/preview/{id}', [MedicalReimbursementController::class, 'previewPdf'])->name('medical.pdf.preview');
            Route::get('/download-receipt/medical-reimbursement/{id}', [MedicalReimbursementController::class, 'downloadReceipt'])->name('medical.download.receipt');

            Route::match(['get', 'post'], '/approval/medical/view/approve/{id}', [MedicalApprovalController::class, 'approve'])->name('medical.approve');
            Route::match(['get', 'post'], '/approval/medical/view/reject/{id}', [MedicalApprovalController::class, 'reject'])->name('medical.reject');
            Route::get('/approval/medical/view/{id}', [MedicalApprovalController::class, 'view_details'])->name('medical.approval.view');

            Route::get('/retrieveMedicalApproverList/{id}', [MedicalReimbursementController::class, 'listApprover'])->name('medical.approver.list');
            Route::get('/retrieveMedicalApproverHistory/{id}', [MedicalApprovalController::class, 'approvalFlow'])->name('medical.approver.history');

            Route::get('/medical-reimbursement/manage-request', [MedicalReimbursementController::class, 'manage'])->name('medical.manage.request');
            Route::post('/medical-reimbursement/manage/disbursed/all', [MedicalReimbursementController::class, 'disbursed_all'])->name('medical.disbursed.all');
            Route::get('/medical-reimbursement/manage/disbursed-item/{formId}', [MedicalReimbursementController::class, 'disbursed_item'])->name('medical.disbursed.item');
            Route::post('/medical-reimbursement/manage/disbursed-item-with-slip/{formId}', [MedicalReimbursementController::class, 'disbursed_item_with_slip'])->name('medical.disbursed.item.with.slip');

            Route::get('/medical-reimbursement/slip/{id}', [MedicalReimbursementController::class, 'downloadSlip'])->name('medical.download.slip');
            Route::get('/medical-reimbursement/manage/view/{id}', [MedicalReimbursementController::class, 'manage_view_details'])->name('medical.manage.view');
            Route::get('/medical-reimbursement/create_order_letter/{id}', [MedicalReimbursementController::class, 'create_order_letter'])->name('medical.create.order.letter');
            Route::post('/medical-reimbursement/manage/reject-request/{formId}', [MedicalReimbursementController::class, 'reject_request'])->name('medical.reject.request');
            Route::get('/medical-reimbursement/export/request/{id}', [MedicalReimbursementController::class, 'export'])->name('medical.export');
            Route::post('/medical-reimbursement/create_multiple_order_letter', [MedicalReimbursementController::class, 'create_multiple_order_letter'])->name('medical.create.multiple.order.letter');

            Route::get('/medical-reimbursement/payment', [MedicalReimbursementController::class, 'payment'])->name('medical.payment');
            Route::get('/medical-reimbursement/payment/view/item/{id}', [MedicalReimbursementController::class, 'disbursed_view_details'])->name('medical.payment.view');

            // Medical Balance Management
            Route::get('/medical-reimbursement/manage', [MedicalBalanceController::class, 'index_manage'])->name('medical.balance.manage');
            Route::post('/medical-reimbursement/manage/add_balance', [MedicalBalanceController::class, 'add_balance'])->name('medical.balance.add');
            Route::put('/medical-reimbursement/manage/edit_balance/{id}', [MedicalBalanceController::class, 'edit_balance'])->name('medical.balance.edit');
            Route::delete('/medical-reimbursement/manage/delete/{id}', [MedicalBalanceController::class, 'delete_balance'])->name('medical.balance.delete');
        });

        Route::get('/retrieveApproverList/{id}', [ReimbursementApprovalController::class, 'listApprover'])->name('reimburse.list.approver');
        Route::get('/retrieveApproverHistory/{id}', [ReimbursementApprovalController::class, 'approvalFlow'])->name('reimburse.approver.history');

        // Location Project Route
        Route::get('/getLocationProject/{id}', [TimesheetController::class, 'getLocationProject'])->name('ts.location.list');

        // Vendor List Routes
        Route::get('/vendor-list', [VendorController::class, 'index'])->name('vendor.index');
        Route::post('/vendor-list/new-entry', [VendorController::class, 'new_entry'])->name('vendor.add');
        Route::get('/vendor-list/item/delete/{id}', [VendorController::class, 'delete'])->name('vendor.delete');

        // Exection Routes
        Route::get('/company-regulation/commands', [CommandsController::class, 'index'])->name('commands');
        Route::get('/get-data/timesheet-absence', [AttendanceController::class, 'downloadLogData'])->name('getData');
        Route::get('/send-data/timesheet-absence', [AttendanceController::class, 'sendData'])->name('sendData');
        Route::put('/myprofile/cv_upload/{id}', [MyProfileController::class, 'upload_cv'])->name('upload.cv');
        Route::put('/myprofile/upload-picture/{id}', [MyProfileController::class, 'upload_picture'])->name('upload.picture');
        Route::get('/checkIsHoliday', [TimesheetController::class, 'checkIsHoliday'])->name('check.holiday');
        Route::post('/import-check-in-out', [AttendanceController::class, 'import'])->name('import.checkinout');
        Route::post('/authenticate-user', [ReviewController::class, 'authenticate'])->name('authenticate.user');

    });

    Route::middleware(['checkUserAccess:904'])->group(function () {
        //alowed method
        Route::get('/manage-allowed-method', [ManageAccessController::class, 'manage_request'])->name('manage.request');
        Route::post('/assign-role-to-methods', [ManageAccessController::class, 'grant_method_access_to_roles'])->name('assign.roles.to.method');
        Route::get('/reset-methods-access/{id}', [ManageAccessController::class, 'remove_methods_access'])->name('remove.method.access');
    });
});

require __DIR__.'/auth.php';
