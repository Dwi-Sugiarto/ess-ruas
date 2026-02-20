@extends('layouts.main')

@section('active-leave')
active font-weight-bold
@endsection

@section('show-leave')
show
@endsection

@section('content')
<h1 class="h4 mb-2 text-gray-800 font-weight-bold"><i class="fas fa-plane-departure"></i> Manage Leaves</h1>
<p class="mb-4">Manage your employees leave quotas.</p>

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
@yield('manage-leave-user-info')
@yield('manage-leave-table')

<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Leave Requests & Quota Management Guidelines</h6>
        <ul class="ml-4">
            <li>This section allows for the management of employee leave requests and their available leave quotas. Verify that each request complies with policy and available balances before approval.</li>
            <li>Monitor and update leave quotas to ensure employees have accurate information regarding their remaining days and entitlements.</li>
            <li>Export leave data for reporting and planning purposes, which can help managers anticipate staffing needs and avoid scheduling conflicts.</li>
            <li>Ensure that employees are promptly notified of approvals, rejections, or quota adjustments, maintaining clear communication for transparency.</li>
            <li>Any modifications to leave quotas should be carefully documented to maintain accurate records for payroll and audit purposes.</li>
        </ul>
    </div>
</div>
<style>
.action{
    width: 190px;
}
.invisible {
    border-top: none;
    border-bottom: none;
}
</style>
@endsection
