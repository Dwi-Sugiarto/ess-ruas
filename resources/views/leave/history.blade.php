@extends('layouts.main')

@section('active-leave')
active font-weight-bold
@endsection

@section('show-leave')
show
@endsection

@section('leave-entry')
font-weight-bold
@endsection

@section('css-js-if-exist')
<!-- jQuery UI CSS (required for multidatespicker) -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<!-- jQuery UI JS -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<!-- multidatespicker JS -->
<script src="https://cdn.rawgit.com/dubrox/Multiple-Dates-Picker-for-jQuery-UI/master/jquery-ui.multidatespicker.js"></script>
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 font-weight-bold mb-2 text-gray-800"><i class="fas fa-plane-departure"></i> Leave History</h1>
        <p class="mb-4">Create & Display log of history of your leave request.</p>
    </div>
    <div class="d-sm-flex"> <!-- Add this div to wrap the buttons -->
        {{-- <button class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target=".leaveUsage" id="manButton" style="margin-right: 5px;"><i class="fas fa-eye"></i> Leave Information</button> --}}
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
<div class="row text-center">
    <div class="col-md-3 mb-4 p_assignment">
        <div class="card border-primary h-100 position-relative">
          <div class="card-body" style="position: relative;">
            <a href="#" class="position-absolute view-modal-leave-balance" data-toggle="modal" data-target=".leaveBalance" style="top: 10px; right: 15px; z-index: 1;">
              <i class="fas fa-external-link-alt fa-md ml-2" style="color: rgb(181, 181, 181);"></i>
            </a>
            <div class="display-4 text-primary font-weight-bold">{{ $totalQuota }}</div>
            <h6 class="card-title mt-2">Days available</h6>
            <small class="text-muted">Leave Balance Available</small>
          </div>
        </div>
    </div>

    <div class="col-md-3 mb-4 p_assignment">
      <div class="card h-100 position-relative">
        <div class="card-body" style="position: relative;">
            <a href="#" class="position-absolute edit-tool" style="top: 10px; right: 15px; z-index: 1;" data-toggle="modal" data-target=".leaveUsage">
                <i class="fas fa-external-link-alt fa-md ml-2" style="color: rgb(181, 181, 181);"></i>
            </a>
          <div class="display-4 font-weight-bold">4</div>
          <h6 class="card-title mt-2">Leave Usage</h6>
          <small class="text-muted">Leave Requested This Year</small>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-4 p_assignment">
      <div class="card h-100 position-relative">
        <div class="card-body" style="position: relative;">
            <a href="#" class="position-absolute edit-tool" style="top: 10px; right: 15px; z-index: 1;" data-toggle="modal" data-target=".none">
                <i class="fas fa-external-link-alt fa-md ml-2" style="color: rgb(181, 181, 181);"></i>
            </a>
          <div class="display-4 font-weight-bold">-</div>
          <h6 class="card-title mt-2">Days upcoming</h6>
          <small class="text-muted">- days decision taken</small>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-4 p_assignment">
      <div class="card h-100 position-relative">
        <div class="card-body" style="position: relative;">
            <a href="#" class="position-absolute edit-tool" style="top: 10px; right: 15px; z-index: 1;" data-toggle="modal" data-target=".jointHolidays">
                <i class="fas fa-external-link-alt fa-md ml-2" style="color: rgb(181, 181, 181);"></i>
            </a>
          <div class="display-4 font-weight-bold">{{ count($cutiBersamaList) }}</div>
          <h6 class="card-title mt-2">Joint Holiday</h6>
          <small class="text-muted">Joint Holiday This Month</small>
        </div>
      </div>
    </div>
  </div>
{{-- <div class="row zoom90">
    <!-- Area Chart -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold">Employee Information</h6>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th>User ID</th>
                        <td style="text-align: start; font-weight:500">: {{Auth::user()->id}}</td>
                    </tr>
                    <tr>
                        <th>Employee ID</th>
                        <td style="text-align: start; font-weight:500">: {{Auth::user()->users_detail->employee_id}}</td>
                    </tr>
                    <tr>
                        <th>Full Name</th>
                        <td style="text-align: start; font-weight:500">: {{Auth::user()->name}}</td>
                    </tr>
                    <tr>
                        <th>Hired Date</th>
                        <td style="text-align: start; font-weight:500">: {{ \Carbon\Carbon::createFromFormat('Y-m-d', Auth::user()->users_detail->hired_date)->format('d-M-Y') }}</td>
                    </tr>
                  </tr>
              </table>
            </div>
        </div>
    </div>

    <!-- Pie Chart -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold">Leave Balance</h6>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <table class="table table-borderless table-sm" width="100%" cellspacing="0">
                    <tr>
                      <tr>
                          <th width="300px">Leaves Balance</th>
                          <td style="text-align: start; font-weight:500">: {{ $empLeaveQuotaAnnualSum }}</td>
                      </tr>
                      <tr>
                          <th>Leave Quota Used</th>
                          <td style="text-align: start; font-weight:500">: {{ $empLeaveQuotaFiveYearTerm }}</td>
                      </tr>
                      <tr class="text-danger">
                          <th>Weekend Replacement</th>
                          <td style="text-align: start; font-weight:500">: {{ $empLeaveQuotaWeekendReplacement }}</td>
                      </tr>
                      <tr>
                          <th>Total Leave Available</th>
                          <td style="text-align: start; font-weight:500">: {{ $totalQuota }}</td>
                      </tr>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div> --}}

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Leave History</h6>
        <div class="text-right">
            <a class="btn btn-primary btn-sm text-white" type="button" data-toggle="modal" data-target="#leaveRequest" id="leaveRequestBtn">+ Create Request</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered zoom90" id="myLeave" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Request Date</th>
                        <th>Qouta Used</th>
                        <th>Leave Dates</th>
                        <th>Total Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th width='120px'>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leaveRequests as $lr)
                        <tr>
                            <td data-order="{{$lr->req_date}}">{{ \Carbon\Carbon::createFromFormat('Y-m-d', $lr->req_date)->format('d-M-Y') }}</td>
                            <td>{{ $lr->leave->description }}</td>
                            <td>
                                @foreach ($lr->dateGroups as $key => $group)
                                    @if ($key > 0)
                                        -
                                    @endif
                                    @php
                                    asort($group['dates']);
                                    @endphp
                                    {{ implode(',', $group['dates']) }} {{ $group['monthYear'] }}
                                @endforeach
                            </td>
                            <td>{{ $lr->total_days }}</td>
                            <td>{{ $lr->reason }}</td>
                            <td>{!! $lr->approvalStatus !!}</td>
                            <td class="action text-center">
                                @php
                                    $approved = false;
                                @endphp

                                @foreach ($lr->leave_request_approval as $stat)
                                    @if ($stat->status == 29 || $stat->status == 20 || $stat->status == 404)
                                        <a class="btn btn-secondary btn-sm text-white" data-toggle="modal" and data-target="#leaveRequestDetailModal" data-id="{{ $lr->id }}">
                                            <i class="fas fa-fw fa-eye fa-sm text-white-50"></i> View Details
                                        </a>
                                        @php
                                            $approved = true;
                                            break;
                                        @endphp
                                    @endif
                                @endforeach

                                @unless ($approved)
                                    <a class="btn btn-secondary btn-sm mr-2 text-white" data-toggle="modal" and data-target="#leaveRequestDetailModal" data-id="{{ $lr->id }}">
                                        <i class="fas fa-fw fa-eye fa-sm text-white-50"></i> Details
                                    </a>
                                    <a href="javascript:void(0)" class="btn btn-danger btn-sm text-white cancel-btn" data-id="{{ $lr->id }}">
                                        <i class="fas fa-fw fa-ban fa-sm text-white-50"></i> Cancel
                                    </a>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="leaveRequest" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">New Leave Request<a id="entry-date-update"></a></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="post" id="leave-request" action="{{ route('leave.entry') }}">
                @csrf
				<div class="modal-body" style="">
                    <div class="col-md-12 zoom90">
                        @if ($message = Session::get('disclaimer'))
                        <div class="alert alert-warning alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Quota Used :</label>
                                    <select class="form-control" name="quota_used" id="quota_used" required>
                                        <option disabled>Select Type...</option>
                                        @foreach($leaveType as $l)
                                        <option value="{{$l->id}}">{{ $l->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email">Date :</label>
                                    <input type="text" class="form-control date" name="datepickLeave" id="datepickLeave" autocomplete="off" placeholder="mm/dd/YYYY" onblur="calculateTotalDays()" required/>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 isWR">
                                <div class="form-group">
                                    <label for="email">CP During Leave :</label>
                                    <input type="text" class="form-control" autocomplete="off" name="cp_number" id="cp_number" placeholder="Fill out your phone number..." required/>
                                </div>
                            </div>
                            <div class="col-md-6 hidWR" style="display: none;">
                                <div class="form-group">
                                    <label for="password">Available :</label>
                                    <input type="number" class="form-control" autocomplete="off" name="avail_wr" id="avail_wr" value="{{ $empLeaveQuotaWeekendReplacement }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Total Leave Days :</label>
                                    <input type="number" class="form-control" required autocomplete="off" name="total_days" id="total_days" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row isWR">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Reason :</label>
                                    <textarea type="text" class="form-control" name="reason" required></textarea>
                                </div>
                            </div>
                        </div>
                        <span style="display: none;" class="text-danger hidWR"><small>Be careful, once submitted, it cannot be undone.</small></span>
                    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                  </div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade leaveUsage" tabindex="-1" role="dialog" aria-labelledby="leaveQuota" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 1000px;" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Leave Usage Information</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
            <div class="modal-body" style="height: 400px; overflow-y: auto;">
                <div class="col-md-12 zoom90">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered zoom90" id="listAssignments" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Date Created</th>
                                            <th>Days Taken</th>
                                            <th>Used For</th>
                                            <th>Quota Used</th>
                                            <th>Deducted Quota</th>
                                            <th>Quota Left</th>
                                            {{-- <th>Active Periode</th>
                                            <th>Expiration</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($leaveQuotaUsage as $lqu)
                                            <tr>
                                                <td data-order="{{$lqu->req_date}}">{{ \Carbon\Carbon::createFromFormat('Y-m-d', $lqu->req_date)->format('d-M-Y') }}</td>
                                                <td>{{ $lqu->requested_days }} Days</td>
                                                <td>{{ $lqu->description }}</td>
                                                <td>{{ $lqu->leave->description }}</td>
                                                <td>{{ $lqu->quota_used }}</td>
                                                <td>{{ $lqu->emp_leave_quota->quota_left }}</td>
                                                {{-- <td>{{ $lqu->emp_leave_quota->active_periode }}</td>
                                                <td>{{ $lqu->emp_leave_quota->expiration }}</td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div><br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade leaveBalance" tabindex="-1" role="dialog" aria-labelledby="leaveQuota" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 1000px;" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Leave Quota Information</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
            <div class="modal-body" style="height: 400px; overflow-y: auto;">
                <div class="col-md-12 zoom90">
                    <div class="row">
                        <div class="col-md-12">
                            {{-- <h6 class="h6 text-danger mb-2"><i>Leave Quota Information</i></h6> --}}
                            <div class="table-responsive">
                                <table class="table table-bordered zoom90" id="dataTableProject" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Periode</th>
                                            <th>Leave Type</th>
                                            <th>Active Periode</th>
                                            <th>Expired On</th>
                                            <th>Status</th>
                                            <th>Quota Used</th>
                                            <th>Quota Left</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($leaveQuotaAnnual as $lqa)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $lqa->active_periode)->format('Y') }}</td>
                                                <td>{{ $lqa->leave->description }}</td>
                                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $lqa->active_periode)->format('d-M-Y') }}</td>
                                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $lqa->expiration)->format('d-M-Y') }}</td>
                                                <td><?php
                                                if($lqa->expiration < date('Y-m-d')){
                                                    echo '<h6 class="h6 text-danger mb-2"><i>Expired</i></h6>';
                                                } else {
                                                    echo '<h6 class="h6 text-primary mb-2"><i>Active</i></h6>';
                                                }
                                                ?></td>
                                                <td>{{ $lqa->quota_used }} Days <small><i>out of {{ $lqa->leave->leave_quota }}</i></small></td>
                                                <td>{{ $lqa->quota_left }} Days</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div><br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade jointHolidays" tabindex="-1" role="dialog" aria-labelledby="leaveQuota" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 1000px;" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Holidays in This Month</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
            <div class="modal-body" style="height: 400px; overflow-y: auto;">
                <div class="col-md-12 zoom90">
                    <div class="row">
                        <div class="col-md-12">
                            {{-- <h6 class="h6 text-danger mb-2"><i>Leave Quota Information</i></h6> --}}
                            <div class="table-responsive">
                                <table class="table table-bordered zoom90" id="myProjects" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Summary</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cutiBersamaList as $holiday)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($holiday['date'])->format('d-m-Y') }}</td>
                                                <td>{{ $holiday['summary'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div><br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="leaveRequestDetailModal" tabindex="-1" role="dialog" aria-labelledby="leaveRequestDetailModal" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header d-flex flex-row align-items-center justify-content-between">
          <h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Leave Request Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
            <div class="modal-body zoom90" style="height: 400px; overflow-y: auto;">
                {{-- <h6 class="h5 mb-2 text-gray-800">Approval Status : <span class="text-primary" id="approver"></span></i></h6> --}}
                <div class="table-responsive">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <table style="border: none;">
                                    <tbody>
                                        <tr>
                                            <td class="bold">Request By</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="request_by_detail" value="" disabled></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Leave Quota Used</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="quota_used_detail" value="" disabled></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Leave Dates</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="leave_dates_detail" value="" disabled></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Reason</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="reason_detail" value="" disabled></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table style="border: none;">
                                    <tbody>
                                        <tr>
                                            <td class="bold">Deducted Quota</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="total_days_detail" value="" disabled></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Lead Approver</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="approver_detail" value="" disabled></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Request Date</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="request_date_detail" value="" disabled></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Last Updated</td>
                                            <td width="10px">:</td>
                                            <td><input class="form-control transparent-input" type="text" id="last_updated_detail" value="" disabled></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div><br>
                    </div>
                    <table class="table table-bordered zoom90" width="100%" cellspacing="0">
                        <thead class="thead-dark">
                            <tr>
                                <th>Request To</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Updated At</th>
                            </tr>
                        </thead>
                        <tbody id="leaveRequestDetails">
                            <!-- Ajax Data -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
var now = new Date();
var startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 7);

$(function() {
    $('#datepickLeave').multiDatesPicker({
        dateFormat: "mm/dd/yy",
        minDate: startDate,       // Prevent selecting past dates
    });
});
$(document).ready(function() {
    $('#quota_used').change(function() {
        var selectedQuota = $(this).val();

        if (selectedQuota === "100") {
            $('.isWR').hide();
            $('.hidWR').show();
            $('#leave-request').attr('action', '{{ route('weekend.replacement.entry') }}');
        } else {
            // Restore original form action
            $('#leave-request').attr('action', '{{ route('leave.entry') }}');
            $('.isWR').show();
            $('.hidWR').hide();
        }
    });
});
function calculateTotalDays() {
    var dateInput = document.getElementById('datepickLeave');
    var selectedDates = dateInput.value.split(',');

    var totalDays = selectedDates.length; // Initialize total days with the number of selected dates

    document.getElementById('total_days').value = totalDays;
}
</script>
<script>
    // Attach click event to the cancel button
    document.querySelectorAll('.cancel-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            var leaveId = this.getAttribute('data-id');
            var url = '/leave/history/cancel/' + leaveId;

            // Show SweetAlert confirmation dialog
            swal({
                title: "Are you sure?",
                text: "Once canceled, you will not be able to recover this leave request!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willCancel) => {
                if (willCancel) {
                    // If the user confirms, redirect to the cancel URL
                    window.location.href = url;
                }
            });
        });
    });
</script>
<style>
.action{
    width: 205px;
}
.transparent-input {
	background-color:transparent !important;
	border:none !important;
}
</style>
@endsection

@section('javascript')
<script src="{{ asset('js/leave.js') }}"></script>
@endsection
