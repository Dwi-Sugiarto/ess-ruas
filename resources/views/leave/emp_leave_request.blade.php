@extends('leave.manage_leave_layout')

@section('css-js-if-exist')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" rel="stylesheet"/>
@endsection

@section('leave-request')
font-weight-bold
@endsection

@section('manage-leave-user-info')
<div class="row zoom90">
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#collapseCardExample" class="d-block card-header py-3" data-toggle="collapse"
                role="button" aria-expanded="true" aria-controls="collapseCardExample">
                <h6 class="m-0 font-weight-bold text-dark">Employee Information</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="collapseCardExample">
                <div class="card-body">
                    <div class="col-md-12">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th>User ID</th>
                                <td style="text-align: start; font-weight:500">: {{ $user_info->id }}</td>
                            </tr>
                            <tr>
                                <th>Employee ID</th>
                                <td style="text-align: start; font-weight:500">: {{$user_info->users_detail->employee_id}}</td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td style="text-align: start; font-weight:500">: {{$user_info->name}}</td>
                            </tr>
                            <tr>
                                <th>Hired Date</th>
                                <td style="text-align: start; font-weight:500">: {{$user_info->users_detail->hired_date}}</td>
                            </tr>
                          </tr>
                      </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#collapseCardProject" class="d-block card-header py-3" data-toggle="collapse"
                role="button" aria-expanded="true" aria-controls="collapseCardProject">
                <h6 class="m-0 font-weight-bold text-dark">Leave Balance</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="collapseCardProject">
                <div class="card-body">
                    <div class="col-md-12">
                        <table class="table table-borderless table-sm" width="100%" cellspacing="0">
                            <tr>
                            <tr>
                                <th width="300px">Leaves Balance</th>
                                <td style="text-align: start; font-weight:500">: {{ $empLeaveQuotaAnnual }}</td>
                            </tr>
                            <tr>
                                <th>5 Year Term</th>
                                <td style="text-align: start; font-weight:500">: {{ $empLeaveQuotaFiveYearTerm }}</td>
                            </tr>
                            <tr>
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
        </div>
    </div>
</div>
@endsection

@section('manage-leave-table')
<div class="card shadow mb-4 zoom90">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-dark">Employee's Leaves Requests</h6>
        {{-- <div class="text-right">
            <a data-toggle="modal" data-target="#addLeave" class="btn btn-primary btn-sm btn-edit"><i class="fas fa-fw fa-plus"></i> Add New</a>
        </div> --}}
    </div>
    <div class="card-body">
        <table class="table table-bordered zoom90" id="dataTableProject" width="100%" cellspacing="0">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>Request Date</th>
                    <th>Quota Used</th>
                    <th>Leave Days</th>
                    <th>Total</th>
                    <th>Reason</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody><?php $no = 1; ?>
                @foreach ($leaveRequests as $lr)
                    <tr>
                        <td class="hoverable-cell" data-item-id="{{ $lr->id }}">{{ $no++ }}</td>
                        <td class="hoverable-cell" data-item-id="{{ $lr->id }}">{{ $lr->req_date }}</td>
                        <td class="hoverable-cell" data-item-id="{{ $lr->id }}"><span>{{ $lr->leave->description }}</span></td>
                        <td class="hoverable-cell" data-item-id="{{ $lr->id }}">
                            <div class="row">
                                <div class="col-md-10">
                                    @foreach ($lr->dateGroups as $key => $group)
                                        @if ($key > 0)
                                            -
                                        @endif
                                        @php
                                            asort($group['dates']);
                                        @endphp
                                        {{ implode(',', $group['dates']) }} {{ $group['monthYear'] }}
                                    @endforeach
                                </div>
                                <div class="col-md-2">
                                    <div class="text-right">
                                        <i class="fas fa-fw fa-edit fa-sm"></i>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="hoverable-cell" data-item-id="{{ $lr->id }}">{{ $lr->total_days }} Days</td>
                        <td class="hoverable-cell" data-item-id="{{ $lr->id }}">{{ $lr->reason }}</td>
                        <td class="text-center" class="hoverable-cell" data-item-id="{{ $lr->id }}">
                            @php
                                $approved = false;
                            @endphp

                            @foreach ($lr->leave_request_approval as $stat)
                                @if ($stat->status == 29 || $stat->status == 20 || $stat->status == 404)
                                <a href="/leave/request/manage/id/{{$lr->req_by}}/{{ $month }}/{{$year}}/{{$lr->id}}" class="btn btn-secondary btn-sm"><i class="fas fa-fw fa-edit fa-sm text-white-50"></i> Manage Approval</a>
                                    @php
                                        $approved = true;
                                        break;
                                    @endphp
                                @endif
                            @endforeach

                            @unless ($approved)
                                <a href="/leave/request/manage/id/{{$lr->req_by}}/{{ $month }}/{{$year}}/{{$lr->id}}/approve" class="btn btn-primary btn-sm mr-2"><i class="fas fa-fw fa-check fa-sm text-white-50"></i> Approve</a>
                                <a href="/leave/request/manage/id/{{$lr->req_by}}/{{ $month }}/{{$year}}/{{$lr->id}}/reject" class="btn btn-danger btn-sm mr-2"><i class="fas fa-fw fa-ban fa-sm text-white-50"></i> Reject</a>
                                <a href="/leave/request/manage/id/{{$lr->req_by}}/{{ $month }}/{{$year}}/{{$lr->id}}" class="btn btn-secondary btn-sm"><i class="fas fa-fw fa-edit fa-sm text-white-50"></i> Manage Approval</a>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- The success popup modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <span class="m-0 font-weight-bold text-success">Employee Leave updated successfully.</span>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUpdate" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header border-bottom-1">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="modalUpdateLabel">Update Leave Dates</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="post" id="editItemForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="item_id" id="item_id" value="">
				<div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email">Date :</label>
                                    <input type="text" class="form-control date" name="datepickLeave" id="datepickLeave" autocomplete="off" placeholder="mm/dd/YYYY"/>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Reason :</label>
                                    <textarea type="text" class="form-control" rows="7" required autocomplete="off" name="description" id="description"></textarea>
                                </div>
                            </div>
                        </div>
				    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" id="updateLeaveRequest" class="btn btn-primary" data-dismiss="modal">Save changes</button>
                  </div>
			</form>
		</div>
	</div>
</div>
@endsection

@section('javascript')
<script src="{{ asset('js/leave.js') }}"></script>
<script>
var now = new Date();
var startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 7);

$('.date').datepicker({
    multidate: true
});
$(document).ready(function () {
    // Capture click event on the hoverable cell
    $('.hoverable-cell').on('click', function () {
        // Trigger the modal to open
        $('#modalUpdate').modal('show');
        var itemId = $(this).data('item-id');
        $('#item_id').val(itemId);

        $.ajax({
            url: '/retrieveLeaveRequestData/' + itemId,
            method: 'GET',
            success: function(response) {
                // Populate the form fields with the received data
                $('#description').val(response.reason);
                $('#datepickLeave').val(response.leave_dates);
            },
            error: function(xhr) {
                // Handle error
                console.log(xhr.responseText);
            }
        });
    });
});
$(document).on('click', '#updateLeaveRequest', function() {
    var formData = new FormData($('#editItemForm')[0]); // Use FormData to include the file
    var itemId = $('#item_id').val();

    // Make an AJAX request to update the project data
    $.ajax({
        url: '/leave-request/update/' + itemId,
        method: 'POST', // Use POST instead of PUT
        data: formData,
        contentType: false, // Important for handling file uploads
        processData: false, // Important for handling file uploads
        success: function(response) {
            // Handle success
            console.log(response);

            // Close the modal
            $('#modalUpdate').modal('hide');
            $('#editItemForm')[0].reset();
            window.location.reload();
        },
        error: function(xhr) {
            // Handle error
            console.log(xhr.responseText);
        }
    });
});
</script>
@endsection
