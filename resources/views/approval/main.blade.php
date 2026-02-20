@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<!-- Page Heading -->
<h1 class="h4 mb-2 zoom90 text-gray-800 font-weight-bold"><i class="fas fa-calendar"></i> Approvals & Submission</h1>
<p class="mb-4">This section displays the approvals and submissions for various requests.</p>

@if ($message = Session::get('success'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif

@if ($message = Session::get('failed'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif

@if ($message = Session::get('marquee'))
<div class="alert alert-danger alert-block text-center">
    <button type="button" class="close" data-dismiss="alert" style="opacity: 0.1;">×</button>
    <strong>{!! $message !!}</strong>
</div>
@endif

@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif
<div class="row">
    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 timesheet">
        <a href="{{ route('approval_primary') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Timesheet Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tsCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 reimburse">
        <a href="{{ route('approval.reimburse') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Reimburse Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $reimbCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 leave">
        <a href="{{ route('approval.leave') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Leave Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $leaveCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plane-departure fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 p_assignment">
        <a href="{{ route('approval.project') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Project Assignment</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-network-wired fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 medical">
        <a href="{{ route('on.development') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Medical Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $medCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hand-holding-medical fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 approval_holidays">
        <a href="{{ route('approval.holidays') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Holidays Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-snowman fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 approval_holidays">
        <a href="{{ route('approval.kpi') }}" class="text-decoration-none">
            <div class="card border-left-secondary shadow py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                KPI Report Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Approval Guidelines</h6>
        <ul class="ml-4">
            <li>Each section represents a different type of request requiring approval, such as <span class="text-danger">Timesheet, Medical, Reimbursement, Leave, and Holiday approvals</span>.</li>
            <li>To submit or approve a request, navigate to the relevant section and follow the prompts to complete the action.</li>
            <li>Ensure all requests are accurate and complete before submitting, as some approvals may have limited submission windows (e.g., <span class="text-danger">Timesheet submissions</span> are only open on the 1st and 30th of the month).</li>
            <li>For approvals that require managerial review, double-check details to prevent delays in processing.</li>
            <li>Clicking on each approval section will display more information about pending requests, allowing for an in-depth review before making a decision.</li>
        </ul>
    </div>
</div>
<script>
    const cardTimesheet = document.querySelector('.timesheet');
    const cardLeave = document.querySelector('.leave');
    const cardMed = document.querySelector('.medical');
    const cardReimburse = document.querySelector('.reimburse');
    const cardP_assignment = document.querySelector('.p_assignment');
    const approval_holidays = document.querySelector('.approval_holidays');

    approval_holidays.addEventListener('mouseover', function() {
        approval_holidays.style.cursor = 'pointer';
    });
    approval_holidays.addEventListener('mouseout', function() {
        approval_holidays.style.cursor = 'default';
    });
    cardTimesheet.addEventListener('mouseover', function() {
    cardTimesheet.style.cursor = 'pointer';
    });
    cardTimesheet.addEventListener('mouseout', function() {
    cardTimesheet.style.cursor = 'default';
    });
    cardLeave.addEventListener('mouseover', function() {
    cardLeave.style.cursor = 'pointer';
    });
    cardLeave.addEventListener('mouseout', function() {
    cardLeave.style.cursor = 'default';
    });
    cardMed.addEventListener('mouseover', function() {
    cardMed.style.cursor = 'pointer';
    });
    cardMed.addEventListener('mouseout', function() {
    cardMed.style.cursor = 'default';
    });
    cardReimburse.addEventListener('mouseover', function() {
    cardReimburse.style.cursor = 'pointer';
    });
    cardReimburse.addEventListener('mouseout', function() {
    cardReimburse.style.cursor = 'default';
    });

    cardP_assignment.addEventListener('mouseover', function() {
    cardP_assignment.style.cursor = 'pointer';
    });
    cardP_assignment.addEventListener('mouseout', function() {
    cardP_assignment.style.cursor = 'default';
    });
</script>
<style>
.action{
    width: 190px;
}
</style>
@endsection
