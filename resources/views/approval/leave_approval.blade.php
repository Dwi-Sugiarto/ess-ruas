@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-plane-departure"></i> Leave Approval</h1>
        <p class="mb-4">Approval Page.</p>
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
        <h6 class="m-0 font-weight-bold">Leave Requests</h6>
        <div class="text-right">
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="password">Month :</label>
                    <select class="form-control" name="month" id="month" required>
                        @foreach (range(1, 12) as $month)
                            <option value="{{ $month }}" @if ($month == $Month) selected @endif>
                                {{ date("F", mktime(0, 0, 0, $month, 1)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="password">Year :</label>
                    <select class="form-control" name="year" id="year" required>
                        @foreach (array_reverse($yearsBefore) as $year)
                            <option value="{{ $year }}">{{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered zoom90" id="approvalLeave" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Request Date</th>
                        <th>Quota Used</th>
                        <th>Leave Dates</th>
                        <th>Total Days</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<!-- Approve/Reject Modal -->
<div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="actionModalLabel">Approval Notes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="actionForm" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="action_notes">Notes:</label>
                        <textarea class="form-control" name="action_notes" id="action_notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="modalSubmitButton">Send & Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Leave Approval Guidelines</h6>
        <ul class="ml-4">
            <li>This section is for reviewing and approving employee leave requests. Please ensure that each request complies with company policies and available leave balances before approving.</li>
            <li>Verify the dates and duration of the leave request, taking into account team workload and project timelines to minimize disruptions.</li>
            <li>Leave records can be exported for tracking and reporting purposes, providing managers with an overview of approved leaves and ensuring proper planning.</li>
            <li>Ensure timely responses to leave requests to facilitate workforce planning and prevent last-minute scheduling conflicts.</li>
            <li>Once a leave request is approved, any changes or cancellations should follow the appropriate approval process to maintain accurate records.</li>
        </ul>
    </div>
</div>
<script>
    $(document).ready(function() {
        var table = $('#approvalLeave').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('approval.leave') }}",
                data: function(d) {
                    d.year = $('#year').val();
                    d.month = $('#month').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'request_date', name: 'request_date' },
                { data: 'quota_used', name: 'quota_used' },
                { data: 'leave_dates', name: 'leave_dates' },
                { data: 'total_days', name: 'total_days' },
                { data: 'reason', name: 'reason' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#month, #year').on('change', function() {
            table.draw();
        });
    });
</script>
<script>
function redirectToPage() {
    var selectedOption = document.getElementById("year").value;
    var url = "{{ url('/approval/leave') }}"; // Specify the base URL

    url += "/" + selectedOption;

    window.location.href = url; // Redirect to the desired page
}
function openModal(actionType, approvalId) {
    let modalTitle = '';
    let modalSubmitText = '';
    let formAction = '';
    let submitButton = document.getElementById('modalSubmitButton');

    if (actionType === 'approve') {
        modalTitle = 'Approval Notes';
        modalSubmitText = 'Send & Approve';
        formAction = `/approval-leave/approve/${approvalId}`;
        submitButton.classList.remove('btn-danger'); // Remove red text for approve button
        submitButton.classList.add('btn-primary'); // Make it a primary button
    } else if (actionType === 'reject') {
        modalTitle = 'Rejection Notes';
        modalSubmitText = 'Send & Reject';
        formAction = `/approval-leave/reject/${approvalId}`;
        submitButton.classList.remove('btn-primary'); // Remove primary class for reject button
        submitButton.classList.add('btn-danger'); // Add red text for reject button
    }

    // Set modal title and button text
    document.getElementById('actionModalLabel').innerText = modalTitle;
    submitButton.innerText = modalSubmitText;

    // Set form action dynamically
    document.getElementById('actionForm').action = formAction;

    // Open the modal
    $('#actionModal').modal('show');
}
</script>
@endsection
