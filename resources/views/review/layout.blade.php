@extends('layouts.main')

@section('active-timesheet')
active font-weight-bold
@endsection

@section('show-timesheet')
show
@endsection

@section('timesheet-review')
font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 font-weight-bold mb-2 text-gray-800"><i class="fas fa-calendar"></i> Timesheet Review</h1>
        <p class="mb-4">Review & Enumerate each employee's timesheet.</p>
    </div>
    <div class="d-sm-flex"> <!-- Add this div to wrap the buttons -->
        @yield('button-up')
    </div>
</div>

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

@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Filter Timesheets</h6>
        <div class="text-right">
            @yield('buttons')
        </div>
    </div>
    @yield('tabs-pane')
    <div class="card-body">
        @yield('body')
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Timesheet Review Guidelines</h6>
        <ul class="ml-4">
            <li>Employee timesheets are accessible for review and approval through this section. Please ensure accuracy before finalizing any entries.</li>
            <li>The timesheet data can be exported to <span class="text-danger">Excel format</span> for further analysis, including calculation of mandays and detailed enumeration.</li>
            <li>Due to the sensitive nature of timesheet data, access to this section requires <span class="text-danger">password authentication</span> and is restricted to authorized personnel only.</li>
            <li>All timesheet records are considered <span class="text-danger">highly confidential</span>. Ensure compliance with data security policies to protect employee privacy and company information.</li>
            <li>For any modifications, verify that all changes are documented and conform to the organization's compliance standards.</li>
        </ul>
    </div>
</div>
<style>
.action{
    width: 190px;
}
</style>
@endsection
