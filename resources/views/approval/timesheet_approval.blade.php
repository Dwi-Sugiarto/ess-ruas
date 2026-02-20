@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<h1 class="h4 mb-2 zoom90 font-weight-bold text-gray-800"><i class="fas fa-calendar"></i> Timesheet Approval</h1>
<p class="zoom90 mb-4">Timesheet Approval @if($Month) - Month : {{ date("F", mktime(0, 0, 0, $Month, 1)) }} @endif</p>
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
        <h6 class="m-0 font-weight-bold" id="judul">Filter Timesheets Approvals</h6>
        {{-- <div class="text-right">
            <a class="d-none d-sm-inline-block btn btn-secondary btn-sm shadow-sm" type="button" href="/timesheet/review/fm/export/{{ $Month }}/{{ $Year }}"><i class="fas fa-fw fa-download fa-sm text-white-50"></i> Export All (XLS)</a>
        </div> --}}
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="password">Month :</label>
                    <select class="form-control" name="monthOpt" id="month" required>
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
                    <select class="form-control" name="yearOpt" id="year" required>
                        @foreach (array_reverse($yearsBefore) as $year)
                            <option value="{{ $year }}" @if ($year == $Year) selected @endif>{{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="approvalsTable" class="table table-bordered zoom90" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Submitted At</th>
                                <th>Timesheet Periode</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Timesheet Approval Guidelines</h6>
        <ul class="ml-4">
            <li>This section is dedicated to the review and approval of employee timesheets. Ensure all entries are accurate before finalizing approvals.</li>
            <li>Only authorized personnel should access and approve timesheets, as these entries impact payroll and attendance records.</li>
            <li>Timesheets can be exported for detailed review, allowing further analysis of work hours and ensuring compliance with company policies.</li>
            <li>Approvals are restricted to specific times of the month (e.g., <span class="text-danger">on the 1st and 10th</span>), so please ensure timely submission and review.</li>
            <li>Approved timesheets are stored for auditing purposes. Once approved, modifications require managerial authorization.</li>
        </ul>
    </div>
</div>
<style>
.action{
    width: 300px;
}
.invisible {
    border-top: none;
    border-bottom: none;
}
</style>
<script>
$(document).ready(function() {
    var table = $('#approvalsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('approval_primary') }}",
            data: function(d) {
                d.yearOpt = $('#year').val();
                d.monthOpt = $('#month').val();
            }
        },
        columns: [
            { data: null, name: 'DT_RowIndex', orderable: false, searchable: false, render: (data, type, row, meta) => meta.row + 1 },
            { data: 'name', name: 'name' },
            { data: 'submitted_at', name: 'submitted_at' },
            { data: 'periode', name: 'periode' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    $('#month, #year').on('change', function() {
        table.draw();
    });
});
</script>
@endsection
